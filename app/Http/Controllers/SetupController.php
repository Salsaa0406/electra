<?php

namespace App\Http\Controllers;

use App\Models\Alternative;
use App\Models\Criterion;
use App\Models\DecisionState;
use App\Services\DefaultSpkService;

class SetupController extends Controller
{
    public function __construct(private DefaultSpkService $defaultSpkService)
    {
    }

    public function index()
    {
        $state = DecisionState::current();
        $defaultCriteria = $this->defaultSpkService->defaultCriteriaDefinitions();
        $totalDefaultAlternatives = Alternative::query()->where('is_default', true)->count();

        return view('setup.index', compact(
            'state',
            'defaultCriteria',
            'totalDefaultAlternatives'
        ));
    }

    public function useDefault()
    {
        $this->defaultSpkService->activateDefaultConfiguration();

        return redirect()
            ->route('criteria.index')
            ->with('success', 'Kriteria default berhasil dimuat. Lanjutkan untuk menentukan bobot kriteria melalui AHP.');
    }

    public function useCustom()
    {
        $this->defaultSpkService->activateCustomConfiguration();

        return redirect()
            ->route('criteria.index')
            ->with('success', 'Mode pengaturan sendiri aktif. Silakan kelola kriteria dan lanjutkan ke pembobotan AHP.');
    }
}
