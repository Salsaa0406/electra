<?php

namespace App\Http\Controllers;

use App\Models\Criterion;
use App\Models\DecisionState;
use App\Services\DecisionWorkflowService;
use App\Services\DefaultSpkService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CriteriaController extends Controller
{
    public function __construct(
        private DecisionWorkflowService $workflowService,
        private DefaultSpkService $defaultSpkService
    ) {
    }

    /**
     * Membaca atribut yang tersedia pada tabel alternatives.
     */
    private function getAvailableCriteria(): array
    {
        $datasetCriteria = $this->defaultSpkService->defaultCriteriaDefinitions();

        if (!Schema::hasTable('alternatives')) {
            return [];
        }

        $columns = Schema::getColumnListing('alternatives');
        $available = [];

        foreach ($datasetCriteria as $criterion) {
            if (in_array($criterion['field'], $columns, true)) {
                $available[] = [
                    'key' => $criterion['field'],
                    'code' => $criterion['code'],
                    'label' => $criterion['name'],
                    'type' => $criterion['type'],
                    'sort_order' => $criterion['sort_order'],
                ];
            }
        }

        return $available;
    }

    private function generateNextCriterionCode(): array
    {
        $codes = Criterion::query()->pluck('code')->toArray();
        $maxNum = 0;

        foreach ($codes as $c) {
            if (preg_match('/^C(\d+)$/i', (string) $c, $matches)) {
                $num = (int) $matches[1];
                if ($num > $maxNum) {
                    $maxNum = $num;
                }
            }
        }

        $nextNum = $maxNum + 1;
        $code = 'C' . $nextNum;

        while (Criterion::query()->where('code', $code)->exists()) {
            $nextNum++;
            $code = 'C' . $nextNum;
        }

        return ['code' => $code, 'sort_order' => $nextNum];
    }

    public function index()
    {
        $state = DecisionState::current();
        if ($state->mode === null) {
            $state->update(['mode' => 'custom']);
        }

        $availableCriteria = $this->getAvailableCriteria();
        $activeCriteria = Criterion::active()->get();

        $selectedCriteria = $activeCriteria
            ->whereNotNull('field')
            ->pluck('field')
            ->toArray();

        $activeFieldTypes = $activeCriteria
            ->whereNotNull('field')
            ->pluck('type', 'field')
            ->toArray();

        $criteriaWeights = $activeCriteria
            ->whereNotNull('field')
            ->pluck('weight', 'field')
            ->toArray();

        return view('criteria.index', compact(
            'state',
            'availableCriteria',
            'activeCriteria',
            'selectedCriteria',
            'activeFieldTypes',
            'criteriaWeights'
        ));
    }

    /**
     * Menyimpan kriteria yang dipilih dari dataset yang tersedia.
     */
    public function store(Request $request)
    {
        $state = DecisionState::current();
        if ($state->mode === 'default') {
            abort(403, 'Kriteria pada mode Data Default tidak dapat diubah.');
        }

        $request->validate([
            'criteria' => 'nullable|array',
            'criteria.*' => 'string',
            'types' => 'nullable|array',
            'types.*' => 'in:benefit,cost',
        ]);

        $availableCriteria = collect($this->getAvailableCriteria())->keyBy('key');
        $selectedFields = $request->input('criteria', []);

        foreach ($selectedFields as $field) {
            if (!$availableCriteria->has($field)) {
                return back()
                    ->withErrors(['criteria' => 'Atribut kriteria tidak valid.'])
                    ->withInput();
            }
        }

        if ($state->mode === null) {
            $state->update(['mode' => 'custom']);
        }

        DB::transaction(function () use ($selectedFields, $request, $availableCriteria, $state) {
            // Deactivate dataset criteria that are unchecked
            $deactivateQuery = Criterion::query()->whereNotNull('field');
            if (count($selectedFields) > 0) {
                $deactivateQuery->whereNotIn('field', $selectedFields);
            }
            $deactivateQuery->update(['is_active' => false]);

            foreach ($selectedFields as $field) {
                $definition = $availableCriteria[$field];
                $existing = Criterion::query()->where('field', $field)->first();

                if ($existing) {
                    $existing->update([
                        'type' => $request->input("types.$field", $existing->type),
                        'is_active' => true,
                    ]);
                } else {
                    $code = $definition['code'];
                    $sortOrder = $definition['sort_order'];
                    if (Criterion::query()->where('code', $code)->exists()) {
                        $generated = $this->generateNextCriterionCode();
                        $code = $generated['code'];
                        $sortOrder = $generated['sort_order'];
                    }

                    Criterion::create([
                        'code' => $code,
                        'name' => $definition['label'],
                        'field' => $field,
                        'type' => $request->input("types.$field", $definition['type']),
                        'weight' => null,
                        'is_default' => true,
                        'is_active' => true,
                        'sort_order' => $sortOrder,
                    ]);
                }
            }

            $this->workflowService->invalidateAhp($state);
        });

        return redirect()
            ->route('criteria.index')
            ->with('success', 'Kriteria berhasil diperbarui. Silakan lanjutkan ke pembobotan AHP.');
    }

    /**
     * Menambahkan kriteria baru buatan pengguna (kode dibuat otomatis oleh sistem).
     */
    public function storeCustom(Request $request)
    {
        $state = DecisionState::current();
        if ($state->mode === 'default') {
            abort(403, 'Kriteria pada mode Data Default tidak dapat ditambah.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:benefit,cost',
        ]);

        if ($state->mode === null) {
            $state->update(['mode' => 'custom']);
        }

        $createdCode = DB::transaction(function () use ($request, $state) {
            $generated = $this->generateNextCriterionCode();

            Criterion::create([
                'code' => $generated['code'],
                'name' => trim($request->name),
                'field' => null,
                'weight' => null,
                'type' => $request->type,
                'is_default' => false,
                'is_active' => true,
                'sort_order' => $generated['sort_order'],
            ]);

            $this->workflowService->invalidateAhp($state);

            return $generated['code'];
        });

        return redirect()
            ->route('criteria.index')
            ->with('success', "Kriteria baru berhasil ditambahkan dengan kode otomatis {$createdCode}.");
    }

    /**
     * Mengubah nama dan jenis kriteria aktif.
     */
    public function update(Request $request, Criterion $criterion)
    {
        $state = DecisionState::current();
        if ($state->mode === 'default') {
            abort(403, 'Kriteria pada mode Data Default tidak dapat diubah.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:benefit,cost',
        ]);

        $typeChanged = $criterion->type !== $request->type;

        DB::transaction(function () use ($criterion, $request, $state, $typeChanged) {
            $criterion->update([
                'name' => trim($request->name),
                'type' => $request->type,
            ]);

            if ($typeChanged) {
                $this->workflowService->invalidateAhp($state);
            }
        });

        return redirect()
            ->route('criteria.index')
            ->with('success', "Kriteria {$criterion->code} berhasil diperbarui.");
    }

    /**
     * Menghapus atau menonaktifkan kriteria yang tidak diperlukan.
     */
    public function destroy(Criterion $criterion)
    {
        $state = DecisionState::current();
        if ($state->mode === 'default') {
            abort(403, 'Kriteria pada mode Data Default tidak dapat dihapus.');
        }

        $code = $criterion->code;

        DB::transaction(function () use ($criterion, $state) {
            $criterion->delete();
            $this->workflowService->invalidateAhp($state);
        });

        return redirect()
            ->route('criteria.index')
            ->with('success', "Kriteria {$code} berhasil dihapus.");
    }
}
