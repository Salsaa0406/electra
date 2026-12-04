<?php

namespace App\Http\Controllers;

use App\Models\Alternative;
use App\Models\Criterion;
use App\Models\DecisionState;
use App\Services\DecisionWorkflowService;
use App\Services\TopsisService;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TopsisController extends Controller
{
    public function __construct(
        private TopsisService $topsisService,
        private DecisionWorkflowService $workflowService
    ) {
    }

    private function prepareTopsisComputation(): array
    {
        $state = DecisionState::current();
        $criteria = Criterion::active()->get();

        $ahpCheck = $this->workflowService->isAhpReady($state, $criteria);
        if (!$ahpCheck['ok']) {
            return ['ok' => false, 'redirect' => $ahpCheck['redirect'], 'message' => $ahpCheck['message']];
        }

        $alternatives = Alternative::selected()->get();
        if ($alternatives->count() < 2) {
            return [
                'ok' => false,
                'redirect' => 'alternatives.index',
                'message' => 'Minimal harus terdapat 2 alternatif terpilih untuk menjalankan perhitungan TOPSIS.',
            ];
        }

        $built = $this->workflowService->buildDecisionMatrix($alternatives, $criteria);
        if (!empty($built['missing'])) {
            return [
                'ok' => false,
                'redirect' => 'alternatives.values',
                'message' => 'Masih terdapat nilai alternatif yang kosong pada matriks keputusan. Silakan lengkapi terlebih dahulu.',
            ];
        }

        try {
            $computed = $this->topsisService->calculate($alternatives, $criteria, $built['matrix']);
        } catch (\InvalidArgumentException $e) {
            return [
                'ok' => false,
                'redirect' => 'alternatives.values',
                'message' => $e->getMessage(),
            ];
        }

        $state->update(['topsis_calculated_at' => now()]);

        return [
            'ok' => true,
            'state' => $state,
            'criteria' => $criteria,
            'alternatives' => $alternatives,
            'computed' => $computed,
        ];
    }

    public function index()
    {
        $prep = $this->prepareTopsisComputation();
        if (!$prep['ok']) {
            return redirect()->route($prep['redirect'])->with('error', $prep['message']);
        }

        $state = $prep['state'];
        $criteria = $prep['criteria'];
        $alternatives = $prep['alternatives'];
        $computed = $prep['computed'];

        return view('topsis.index', [
            'state' => $state,
            'alternatives' => $alternatives,
            'criteria' => $criteria,
            'matrix' => $computed['matrix'],
            'normalized' => $computed['normalized'],
            'weighted' => $computed['weighted'],
            'idealPositive' => $computed['ideal_positive'],
            'idealNegative' => $computed['ideal_negative'],
            'unsortedResults' => $computed['unsorted_results'],
            'results' => $computed['results'],
        ]);
    }

    public function ranking()
    {
        $prep = $this->prepareTopsisComputation();
        if (!$prep['ok']) {
            return redirect()->route($prep['redirect'])->with('error', $prep['message']);
        }

        $state = $prep['state'];
        $criteria = $prep['criteria'];
        $alternatives = $prep['alternatives'];
        $computed = $prep['computed'];

        return view('ranking.index', [
            'state' => $state,
            'criteria' => $criteria,
            'alternatives' => $alternatives,
            'matrix' => $computed['matrix'],
            'normalized' => $computed['normalized'],
            'weighted' => $computed['weighted'],
            'idealPositive' => $computed['ideal_positive'],
            'idealNegative' => $computed['ideal_negative'],
            'unsortedResults' => $computed['unsorted_results'],
            'results' => $computed['results'],
            'bestAlternative' => $computed['results'][0] ?? null,
        ]);
    }

    public function exportCsv(): StreamedResponse|\Illuminate\Http\RedirectResponse
    {
        $prep = $this->prepareTopsisComputation();
        if (!$prep['ok']) {
            return redirect()->route($prep['redirect'])->with('error', $prep['message']);
        }

        $state = $prep['state'];
        $criteria = $prep['criteria'];
        $results = $prep['computed']['results'];

        $filename = 'hasil-perangkingan-ahp-topsis-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($state, $criteria, $results) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM for Excel compatibility
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, ['LAPORAN HASIL SPK METODE AHP-TOPSIS']);
            fputcsv($handle, ['Mode Pengaturan', $state->mode === 'default' ? 'Default' : 'Pengaturan Sendiri']);
            fputcsv($handle, ['Consistency Ratio (CR)', number_format((float) $state->ahp_cr, 6), $state->ahp_is_consistent ? 'Konsisten (<= 0.10)' : 'Tidak Konsisten']);
            fputcsv($handle, []);

            fputcsv($handle, ['BOBOT KRITERIA AHP']);
            fputcsv($handle, ['Kode', 'Nama Kriteria', 'Jenis', 'Bobot AHP', 'Persentase']);
            foreach ($criteria as $c) {
                fputcsv($handle, [
                    $c->code,
                    $c->name,
                    ucfirst($c->type),
                    number_format((float) $c->weight, 6),
                    number_format((float) $c->weight * 100, 2) . '%',
                ]);
            }

            fputcsv($handle, []);
            fputcsv($handle, ['HASIL PERANGKINGAN TOPSIS']);
            fputcsv($handle, ['Peringkat', 'Kode', 'Nama Alternatif', 'Jarak D+', 'Jarak D-', 'Nilai Preferensi (V)', 'Kategori']);
            foreach ($results as $r) {
                fputcsv($handle, [
                    $r['rank'],
                    $r['code'],
                    $r['vehicle_name'],
                    number_format($r['d_positive'], 6),
                    number_format($r['d_negative'], 6),
                    number_format($r['preference'], 6),
                    $r['category'],
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
