<?php

namespace App\Http\Controllers;

use App\Models\Alternative;
use App\Models\Criterion;
use App\Models\DecisionState;

class DashboardController extends Controller
{
    public function index()
    {
        $state = DecisionState::current();
        $activeCriteria = Criterion::active()->get();
        $selectedAlternatives = Alternative::selected()->get();

        $totalCriteria = $activeCriteria->count();
        $totalAlternatives = $selectedAlternatives->count();
        $totalAllAlternatives = Alternative::query()->count();

        $totalBenefit = $activeCriteria->where('type', 'benefit')->count();
        $totalCost = $activeCriteria->where('type', 'cost')->count();

        $alternatives = Alternative::query()->orderBy('id')->get();

        return view('dashboard', compact(
            'state',
            'activeCriteria',
            'totalAlternatives',
            'totalAllAlternatives',
            'totalCriteria',
            'totalBenefit',
            'totalCost',
            'alternatives'
        ));
    }
}
