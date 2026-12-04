<?php

namespace App\Http\Controllers;

use App\Models\Alternative;
use App\Models\AlternativeValue;
use App\Models\Criterion;
use App\Models\DecisionState;
use App\Services\DecisionWorkflowService;
use App\Services\DefaultSpkService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AlternativeController extends Controller
{
    public function __construct(
        private DecisionWorkflowService $workflowService,
        private DefaultSpkService $defaultSpkService
    ) {
    }

    private function generateNextAlternativeCode(): string
    {
        $codes = Alternative::query()->pluck('code')->toArray();
        $maxNum = 0;

        foreach ($codes as $c) {
            if (preg_match('/^A(\d+)$/i', (string) $c, $matches)) {
                $num = (int) $matches[1];
                if ($num > $maxNum) {
                    $maxNum = $num;
                }
            }
        }

        $nextNum = $maxNum + 1;
        $code = 'A' . $nextNum;

        while (Alternative::query()->where('code', $code)->exists()) {
            $nextNum++;
            $code = 'A' . $nextNum;
        }

        return $code;
    }

    public function index()
    {
        $state = DecisionState::current();
        $activeCriteria = Criterion::active()->get();

        $check = $this->workflowService->isAhpReady($state, $activeCriteria);
        if (!$check['ok']) {
            return redirect()
                ->route($check['redirect'])
                ->with('error', $check['message']);
        }

        $alternatives = Alternative::query()->orderBy('id')->get();
        $selectedCount = $alternatives->where('is_selected', true)->count();
        $defaultCount = $alternatives->where('is_default', true)->count();
        $customCount = $alternatives->where('is_default', false)->count();

        return view('alternatives.index', compact(
            'state',
            'activeCriteria',
            'alternatives',
            'selectedCount',
            'defaultCount',
            'customCount'
        ));
    }

    public function selectMode(Request $request, string $mode)
    {
        if (!in_array($mode, ['default', 'custom'], true)) {
            abort(404);
        }

        $state = DecisionState::current();

        DB::transaction(function () use ($mode, $state) {
            $state->update(['alternative_mode' => $mode]);

            if ($mode === 'default') {
                Alternative::query()->where('is_default', true)->update(['is_selected' => true]);
                foreach (Alternative::query()->where('is_default', true)->get() as $alt) {
                    $this->defaultSpkService->syncAlternativeDatasetValues($alt);
                }
            } else {
                // Focus on user-added alternatives (keep default rows in DB untouched)
                Alternative::query()->where('is_default', true)->update(['is_selected' => false]);
                Alternative::query()->where('is_default', false)->update(['is_selected' => true]);
            }
        });

        $msg = $mode === 'default'
            ? 'Menggunakan alternatif yang telah disediakan sistem. Anda juga dapat menambahkan alternatif tambahan.'
            : 'Mode alternatif sendiri aktif. Silakan tambahkan atau kelola alternatif Anda sendiri.';

        return redirect()
            ->route('alternatives.index')
            ->with('success', $msg);
    }

    public function create()
    {
        return view('alternatives.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'vehicle_name' => 'required|string|max:255',
            'vehicle_price' => 'nullable|numeric|min:0',
            'battery_capacity' => 'nullable|numeric|min:0',
            'range_km' => 'nullable|integer|min:0',
            'horsepower' => 'nullable|integer|min:0',
            'seating_capacity' => 'nullable|integer|min:0',
            'charging_time' => 'nullable|integer|min:0',
        ]);

        $alternative = DB::transaction(function () use ($request) {
            $code = $this->generateNextAlternativeCode();

            $alt = Alternative::create([
                'code' => $code,
                'vehicle_name' => trim($request->vehicle_name),
                'vehicle_price' => $request->filled('vehicle_price') ? $request->vehicle_price : null,
                'battery_capacity' => $request->filled('battery_capacity') ? $request->battery_capacity : null,
                'range_km' => $request->filled('range_km') ? $request->range_km : null,
                'horsepower' => $request->filled('horsepower') ? $request->horsepower : null,
                'seating_capacity' => $request->filled('seating_capacity') ? $request->seating_capacity : null,
                'charging_time' => $request->filled('charging_time') ? $request->charging_time : null,
                'is_default' => false,
                'is_selected' => true,
            ]);

            $this->defaultSpkService->syncAlternativeDatasetValues($alt);

            $state = DecisionState::current();
            $state->update(['topsis_calculated_at' => null]);

            return $alt;
        });

        return redirect()
            ->route('alternatives.index')
            ->with('success', "Alternatif {$alternative->code} ({$alternative->vehicle_name}) berhasil ditambahkan.");
    }

    public function update(Request $request, Alternative $alternative)
    {
        $request->validate([
            'vehicle_name' => 'required|string|max:255',
        ]);

        $alternative->update([
            'vehicle_name' => trim($request->vehicle_name),
        ]);

        return redirect()
            ->route('alternatives.index')
            ->with('success', "Nama alternatif {$alternative->code} berhasil diperbarui.");
    }

    
public function toggleSelection(Request $request, Alternative $alternative)
{
    $isNowSelected = !$alternative->is_selected;

    $alternative->update([
        'is_selected' => $isNowSelected,
    ]);

    // Reset status perhitungan TOPSIS karena alternatif berubah
    $state = DecisionState::current();
    $state->update(['topsis_calculated_at' => null]);

    $message = $isNowSelected
        ? 'Alternatif berhasil ditambahkan dalam daftar perangkingan.'
        : 'Alternatif berhasil dikeluarkan dari daftar perangkingan.';

    return redirect()
        ->to(route('alternatives.index') . '#daftar-mobil')
        ->with('success', $message);
}
    public function destroy(Alternative $alternative)
    {
        $label = ($alternative->code ?? '') . ' ' . $alternative->vehicle_name;

        DB::transaction(function () use ($alternative) {
            $alternative->delete();
            $state = DecisionState::current();
            $state->update(['topsis_calculated_at' => null]);
        });

        return redirect()
            ->route('alternatives.index')
            ->with('success', "Alternatif {$label} berhasil dihapus.");
    }

    /**
     * Halaman input nilai alternatif (Matriks Keputusan).
     */
    public function values()
    {
        $state = DecisionState::current();
        $activeCriteria = Criterion::active()->get();

        $check = $this->workflowService->isAhpReady($state, $activeCriteria);
        if (!$check['ok']) {
            return redirect()
                ->route($check['redirect'])
                ->with('error', $check['message']);
        }

        $alternatives = Alternative::selected()->get();
        if ($alternatives->count() < 2) {
            return redirect()
                ->route('alternatives.index')
                ->with('error', 'Minimal harus memilih atau menambahkan 2 alternatif sebelum mengisi matriks keputusan.');
        }

        $built = $this->workflowService->buildDecisionMatrix($alternatives, $activeCriteria);
        $matrixValues = $built['matrix'];

        return view('alternatives.values', compact(
            'state',
            'activeCriteria',
            'alternatives',
            'matrixValues'
        ));
    }

    /**
     * Menyimpan nilai matriks keputusan dan lanjut ke perhitungan TOPSIS.
     */
    public function storeValues(Request $request)
    {
        $state = DecisionState::current();
        $activeCriteria = Criterion::active()->get();

        $check = $this->workflowService->isAhpReady($state, $activeCriteria);
        if (!$check['ok']) {
            return redirect()
                ->route($check['redirect'])
                ->with('error', $check['message']);
        }

        $alternatives = Alternative::selected()->get();
        if ($alternatives->count() < 2) {
            return redirect()
                ->route('alternatives.index')
                ->with('error', 'Minimal harus terdapat 2 alternatif terpilih.');
        }

        $rules = [];
        $messages = [];
        foreach ($alternatives as $alt) {
            foreach ($activeCriteria as $crit) {
                $key = "values.{$alt->id}.{$crit->id}";
                $rules[$key] = 'required|numeric|min:0';
                $messages["{$key}.required"] = "Nilai {$alt->vehicle_name} pada kriteria {$crit->code} wajib diisi.";
                $messages["{$key}.numeric"] = "Nilai {$alt->vehicle_name} pada kriteria {$crit->code} harus berupa angka.";
                $messages["{$key}.min"] = "Nilai {$alt->vehicle_name} pada kriteria {$crit->code} tidak boleh negatif.";
            }
        }

        $validated = $request->validate($rules, $messages);
        $valuesInput = $validated['values'] ?? [];

        // Validate that each criterion column has at least one value > 0 so TOPSIS normalization is well-defined
        foreach ($activeCriteria as $crit) {
            $colSum = 0.0;
            foreach ($alternatives as $alt) {
                $colSum += (float) ($valuesInput[$alt->id][$crit->id] ?? 0);
            }
            if ($colSum <= 0.0) {
                return back()
                    ->withErrors(['values' => "Semua nilai pada kriteria {$crit->code} ({$crit->name}) bernilai 0. Minimal satu alternatif harus memiliki nilai > 0."])
                    ->withInput();
            }
        }

        DB::transaction(function () use ($alternatives, $activeCriteria, $valuesInput, $state) {
            foreach ($alternatives as $alt) {
                foreach ($activeCriteria as $crit) {
                    $numVal = (float) $valuesInput[$alt->id][$crit->id];

                    AlternativeValue::updateOrCreate(
                        [
                            'alternative_id' => $alt->id,
                            'criterion_id' => $crit->id,
                        ],
                        [
                            'value' => $numVal,
                        ]
                    );
                }
            }

            $state->update(['topsis_calculated_at' => now()]);
        });

        return redirect()
            ->route('ranking.index')
            ->with('success', 'Penilaian alternatif berhasil diproses. Berikut hasil rekomendasi mobil listrik.');
    }

    public function importCsv(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt|max:2048',
        ]);

        $file = fopen($request->file('file')->getRealPath(), 'r');

        if (!$file) {
            return back()->with('error', 'File CSV tidak dapat dibaca.');
        }

        fgetcsv($file);

        $added = 0;
        $skipped = 0;
        $seen = [];

        while (($row = fgetcsv($file, 0, ',')) !== false) {
            if (count($row) < 7 || trim(implode('', $row)) === '') {
                continue;
            }

            $row[0] = preg_replace('/^\xEF\xBB\xBF/', '', $row[0]);
            $name = trim($row[0]);

            if (
                $name === '' ||
                !is_numeric($row[1]) ||
                !is_numeric($row[2]) ||
                !is_numeric($row[3]) ||
                !is_numeric($row[4]) ||
                !is_numeric($row[5]) ||
                !is_numeric($row[6])
            ) {
                fclose($file);
                return back()->with('error', 'Terdapat data CSV yang tidak valid.');
            }

            $values = [
                'vehicle_name' => $name,
                'vehicle_price' => $row[1],
                'battery_capacity' => $row[2],
                'range_km' => $row[3],
                'horsepower' => $row[4],
                'seating_capacity' => $row[5],
                'charging_time' => $row[6],
            ];

            $key = json_encode(array_values($values));

            if (isset($seen[$key])) {
                $skipped++;
                continue;
            }

            $seen[$key] = true;

            $exists = Alternative::query()
                ->where('vehicle_name', $values['vehicle_name'])
                ->where('vehicle_price', $values['vehicle_price'])
                ->where('battery_capacity', $values['battery_capacity'])
                ->where('range_km', $values['range_km'])
                ->where('horsepower', $values['horsepower'])
                ->where('seating_capacity', $values['seating_capacity'])
                ->where('charging_time', $values['charging_time'])
                ->exists();

            if ($exists) {
                $skipped++;
                continue;
            }

            $values['code'] = $this->generateNextAlternativeCode();
            $values['is_default'] = false;
            $values['is_selected'] = true;

            $alt = Alternative::create($values);
            $this->defaultSpkService->syncAlternativeDatasetValues($alt);
            $added++;
        }

        fclose($file);

        return redirect()->route('alternatives.index')
            ->with('success', "$added data berhasil ditambahkan. $skipped data duplikat dilewati.");
    }
}
