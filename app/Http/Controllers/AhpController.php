<?php

namespace App\Http\Controllers;

use App\Models\AhpComparison;
use App\Models\Criterion;
use App\Models\DecisionState;
use App\Services\AhpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\DefaultSpkService;

class AhpController extends Controller
{
    public function __construct(
        private AhpService $ahpService,
        private DefaultSpkService $defaultSpkService)
    {
    }

    /**
     * Penjelasan tingkat kepentingan Skala Saaty (1-9) untuk isi dropdown matriks.
     */
    private function saatyLevels(): array
    {
        return [
            '1' => 'Sama penting',
            '2' => 'Nilai antara (sama - sedikit lebih penting)',
            '3' => 'Sedikit lebih penting',
            '4' => 'Nilai antara (sedikit lebih - lebih penting)',
            '5' => 'Lebih penting',
            '6' => 'Nilai antara (lebih - sangat lebih penting)',
            '7' => 'Sangat lebih penting',
            '8' => 'Nilai antara (sangat lebih - mutlak lebih penting)',
            '9' => 'Mutlak lebih penting',
        ];
    }

    public function index()
    {
        $state = DecisionState::current();
        $criteria = Criterion::active()->get();
        if ($criteria->count() < 2) {
            return redirect()
                ->route('criteria.index')
                ->with('error', 'Minimal harus terdapat 2 kriteria aktif untuk melakukan pembobotan AHP.');
        }
        if ($state->mode === 'default') {
            $defaultAhp = $this->defaultSpkService->defaultWeights();

            foreach ($criteria as $criterion) {
                $criterion->weight =
                    $defaultAhp['weights'][$criterion->code] ?? null;
            }

            return view('ahp.index', [
                'state' => $state,
                'criteria' => $criteria,
                'savedLabels' => [],
                'saatyLevels' => $this->saatyLevels(),
                'totalQuestions' => 0,
                'ahpResult' => $defaultAhp['result'],
                'showWizard' => false,
            ]);
        }

        // Muat jawaban perbandingan yang pernah disimpan untuk kriteria aktif.
        $criteriaIds = $criteria->pluck('id')->toArray();
        $savedComparisons = AhpComparison::query()
            ->whereIn('criterion_row_id', $criteriaIds)
            ->whereIn('criterion_col_id', $criteriaIds)
            ->get();

        $scaleMap = $this->ahpService->saatyScaleMap();
        $savedLabels = [];
        foreach ($savedComparisons as $comp) {
            $label = trim((string) $comp->ratio_label);

            // Hanya label yang valid pada Skala Saaty yang dipakai.
            if (array_key_exists($label, $scaleMap)) {
                $savedLabels[$comp->criterion_row_id][$comp->criterion_col_id] = $label;
            }
        }

        // Jumlah dropdown/pertanyaan dihitung otomatis: k(k-1)/2.
        $n = $criteria->count();
        $totalQuestions = intdiv($n * ($n - 1), 2);

        $ahpResult = $state->ahp_details;
        $showWizard = request()->boolean('ulang') || $ahpResult === null;

        return view('ahp.index', [
            'state' => $state,
            'criteria' => $criteria,
            'savedLabels' => $savedLabels,
            'saatyLevels' => $this->saatyLevels(),
            'totalQuestions' => $totalQuestions,
            'ahpResult' => $ahpResult,
            'showWizard' => $showWizard,
        ]);
    }

    public function calculate(Request $request)
    {
        $state = DecisionState::current();

    if ($state->mode === 'default') {
        abort(403, 'Pembobotan AHP tidak dapat diubah pada mode Data Default.');
    }
        $criteria = Criterion::active()->get();
        $n = $criteria->count();

        if ($n < 2) {
            return redirect()
                ->route('criteria.index')
                ->with('error', 'Minimal harus terdapat 2 kriteria aktif untuk perhitungan AHP.');
        }

        $scaleMap = $this->ahpService->saatyScaleMap();
        $inputMatrix = $request->input('comparisons', []);

        $upperTriangle = [];
        for ($i = 0; $i < $n; $i++) {
            for ($j = $i + 1; $j < $n; $j++) {
                $rowId = $criteria[$i]->id;
                $colId = $criteria[$j]->id;
                $val = $inputMatrix[$rowId][$colId] ?? null;
                $valStr = $val !== null ? trim((string) $val) : '';

                if ($valStr === '' || !array_key_exists($valStr, $scaleMap)) {
                    return back()
                        ->withErrors([
                            'comparisons' => "Nilai perbandingan antara {$criteria[$i]->code} dan {$criteria[$j]->code} tidak valid."
                        ])
                        ->withInput();
                }

                $upperTriangle[$i][$j] = $valStr;
            }
        }

        $criteriaCodes = $criteria->pluck('code')->toArray();
        $built = $this->ahpService->buildMatrixFromUpperTriangle($criteriaCodes, $upperTriangle);

        $ahpResult = $this->ahpService->calculate(
            $criteriaCodes,
            $built['matrix']
        );

        if (!$ahpResult['is_consistent']) {
            $criteriaNames = $criteria->pluck('name')->toArray();

            $ahpResult['review_suggestions'] = $this->ahpService->suggestComparisonsToReview(
                $criteriaCodes,
                $built['matrix'],
                $criteriaNames,
                $built['labels']
            );
        } else {
            $ahpResult['review_suggestions'] = [];
        }

        $state = DecisionState::current();

        DB::transaction(function () use ($criteria, $built, $ahpResult, $state, $n) {
            $criteriaIds = $criteria->pluck('id')->toArray();

            AhpComparison::query()
                ->whereIn('criterion_row_id', $criteriaIds)
                ->whereIn('criterion_col_id', $criteriaIds)
                ->delete();

            for ($i = 0; $i < $n; $i++) {
                for ($j = 0; $j < $n; $j++) {
                    AhpComparison::create([
                        'criterion_row_id' => $criteria[$i]->id,
                        'criterion_col_id' => $criteria[$j]->id,
                        'ratio_label' => $built['labels'][$i][$j],
                        'value' => $built['matrix'][$i][$j],
                    ]);
                }
            }

            if ($ahpResult['is_consistent']) {
                foreach ($criteria as $idx => $criterion) {
                    $criterion->update([
                        'weight' => $ahpResult['weights'][$idx],
                    ]);
                }
            } else {
                // Bobot tidak digunakan TOPSIS sebelum CR memenuhi batas.
                Criterion::query()
                    ->whereIn('id', $criteriaIds)
                    ->update(['weight' => null]);
            }

            $state->update([
                'mode' => $state->mode ?? 'custom',
                'ahp_lambda_max' => $ahpResult['lambda_max'],
                'ahp_ci' => $ahpResult['ci'],
                'ahp_ri' => $ahpResult['ri'],
                'ahp_cr' => $ahpResult['cr'],
                'ahp_is_consistent' => $ahpResult['is_consistent'],
                'ahp_calculated_at' => now(),
                'ahp_details' => $ahpResult,
                'topsis_calculated_at' => null,
            ]);
        });

        if ($ahpResult['is_consistent']) {
            return redirect()
                ->route('ahp.index')
                ->with('success', 'Penilaian kepentingan berhasil dihitung dan sudah konsisten. Anda dapat melanjutkan ke tahap alternatif.');
        }

        return redirect()
            ->route('ahp.index')
            ->with('error', 'Penilaian perbandingan belum konsisten. Silakan tinjau pilihan yang disarankan dan perbaiki penilaian jika diperlukan.');
    }

}