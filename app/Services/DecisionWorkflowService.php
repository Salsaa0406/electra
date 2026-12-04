<?php

namespace App\Services;

use App\Models\Alternative;
use App\Models\AlternativeValue;
use App\Models\Criterion;
use App\Models\DecisionState;
use Illuminate\Support\Collection;

class DecisionWorkflowService
{
    /**
     * Membentuk matriks keputusan berdasarkan nilai alternatif.
     */
    public function buildDecisionMatrix(
        Collection $alternatives,
        Collection $criteria
    ): array {
        $stored = AlternativeValue::query()
            ->whereIn('alternative_id', $alternatives->pluck('id'))
            ->whereIn('criterion_id', $criteria->pluck('id'))
            ->get()
            ->groupBy('alternative_id');

        $matrix = [];
        $missing = [];

        foreach ($alternatives as $alternative) {
            $altValues = isset($stored[$alternative->id])
                ? $stored[$alternative->id]->keyBy('criterion_id')
                : collect();

            foreach ($criteria as $criterion) {
                $val = null;

                if ($altValues->has($criterion->id)) {
                    $val = (float) $altValues[$criterion->id]->value;
                } elseif (
                    $criterion->field &&
                    isset($alternative->{$criterion->field}) &&
                    $alternative->{$criterion->field} !== null
                ) {
                    $val = (float) $alternative->{$criterion->field};
                }

                $matrix[$alternative->id][$criterion->id] = $val;

                if ($val === null) {
                    $missing[] = [
                        'alternative' => $alternative->vehicle_name,
                        'criterion' => $criterion->code .
                            ' (' . $criterion->name . ')',
                    ];
                }
            }
        }

        return [
            'matrix' => $matrix,
            'missing' => $missing,
        ];
    }

    /**
     * Menghapus hasil AHP ketika kriteria atau jenis kriteria berubah.
     * Bobot Default tidak dihapus karena berasal dari konfigurasi sistem.
     */
    public function invalidateAhp(DecisionState $state): void
    {
        if ($state->mode === 'default') {
            $state->update([
                'topsis_calculated_at' => null,
            ]);

            return;
        }

        Criterion::query()->update(['weight' => null]);

        $state->update([
            'ahp_lambda_max' => null,
            'ahp_ci' => null,
            'ahp_ri' => null,
            'ahp_cr' => null,
            'ahp_is_consistent' => false,
            'ahp_calculated_at' => null,
            'ahp_details' => null,
            'topsis_calculated_at' => null,
        ]);
    }

    /**
     * Memeriksa kesiapan bobot sebelum TOPSIS.
     */
    public function isAhpReady(
        DecisionState $state,
        Collection $activeCriteria
    ): array {
        if ($activeCriteria->count() < 2) {
            return [
                'ok' => false,
                'redirect' => 'criteria.index',
                'message' => 'Minimal harus terdapat 2 kriteria aktif sebelum melanjutkan.',
            ];
        }

        if ($state->mode === null) {
            return [
                'ok' => false,
                'redirect' => 'setup.index',
                'message' => 'Silakan pilih pengaturan (Default atau Mengatur Sendiri) terlebih dahulu.',
            ];
        }

        $hasNullWeight = $activeCriteria->contains(
            fn ($c) => $c->weight === null
        );

        $weightSum = (float) $activeCriteria->sum('weight');

        // Mode Default menggunakan bobot tetap dari sistem.
        // Tidak perlu memeriksa CR dari penilaian pengguna.
        if ($state->mode === 'default') {
            if (
                $hasNullWeight ||
                abs($weightSum - 1.0) > 0.01
            ) {
                return [
                    'ok' => false,
                    'redirect' => 'setup.index',
                    'message' => 'Bobot bawaan belum tersedia atau total bobot tidak sama dengan 1. Silakan aktifkan kembali Data Default.',
                ];
            }

            return ['ok' => true];
        }

        // Mode Custom tetap wajib memiliki hasil AHP yang konsisten.
        if (
            !$state->ahp_is_consistent ||
            $state->ahp_cr === null ||
            $state->ahp_cr > 0.10 + 1e-9 ||
            $hasNullWeight ||
            abs($weightSum - 1.0) > 0.01
        ) {
            return [
                'ok' => false,
                'redirect' => 'ahp.index',
                'message' => 'Perhitungan bobot AHP belum selesai atau belum konsisten (CR harus ≤ 0,10).',
            ];
        }

        return ['ok' => true];
    }
}
