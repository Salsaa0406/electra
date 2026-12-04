<?php

namespace App\Services;

use App\Models\Alternative;
use App\Models\AlternativeValue;
use App\Models\Criterion;
use App\Models\DecisionState;
use Illuminate\Support\Facades\DB;

class DefaultSpkService
{
    public function __construct(private AhpService $ahpService)
    {
    }

    public function defaultCriteriaDefinitions(): array
    {
        return [
            [
                'code' => 'C1',
                'field' => 'vehicle_price',
                'name' => 'Harga Kendaraan',
                'type' => 'cost',
                'sort_order' => 1,
            ],
            [
                'code' => 'C2',
                'field' => 'battery_capacity',
                'name' => 'Kapasitas Baterai',
                'type' => 'benefit',
                'sort_order' => 2,
            ],
            [
                'code' => 'C3',
                'field' => 'range_km',
                'name' => 'Jarak Tempuh',
                'type' => 'benefit',
                'sort_order' => 3,
            ],
            [
                'code' => 'C4',
                'field' => 'horsepower',
                'name' => 'Tenaga Kendaraan',
                'type' => 'benefit',
                'sort_order' => 4,
            ],
            [
                'code' => 'C5',
                'field' => 'seating_capacity',
                'name' => 'Kapasitas Kursi',
                'type' => 'benefit',
                'sort_order' => 5,
            ],
            [
                'code' => 'C6',
                'field' => 'charging_time',
                'name' => 'Waktu Pengisian',
                'type' => 'cost',
                'sort_order' => 6,
            ],
        ];
    }

    public function defaultUpperTriangleComparisons(): array
    {
        return [
            'C1' => ['C2' => '2', 'C3' => '1', 'C4' => '3', 'C5' => '5', 'C6' => '2'],
            'C2' => ['C3' => '1/2', 'C4' => '2', 'C5' => '3', 'C6' => '1'],
            'C3' => ['C4' => '3', 'C5' => '5', 'C6' => '2'],
            'C4' => ['C5' => '2', 'C6' => '1/2'],
            'C5' => ['C6' => '1/3'],
        ];
    }

    /**
     * Menghitung bobot tetap dari perbandingan AHP bawaan.
     * Hasil berupa array dengan kode kriteria sebagai key.
     */
    public function defaultWeights(): array
    {
        $definitions = $this->defaultCriteriaDefinitions();
        $codes = array_column($definitions, 'code');
        $comparisons = $this->defaultUpperTriangleComparisons();

        $upperTriangle = [];

        for ($i = 0; $i < count($codes); $i++) {
            for ($j = $i + 1; $j < count($codes); $j++) {
                $upperTriangle[$i][$j] =
                    $comparisons[$codes[$i]][$codes[$j]];
            }
        }

        $built = $this->ahpService->buildMatrixFromUpperTriangle(
            $codes,
            $upperTriangle
        );

        $result = $this->ahpService->calculate(
            $codes,
            $built['matrix']
        );

        return [
            'weights' => array_combine($codes, $result['weights']),
            'result' => $result,
        ];
    }

    /**
     * Mengaktifkan konfigurasi Data Default.
     */
    public function activateDefaultConfiguration(): array
    {
        return DB::transaction(function () {
            $defaultAhp = $this->defaultWeights();
            $weights = $defaultAhp['weights'];
            $ahpResult = $defaultAhp['result'];

            Criterion::query()
                ->where('is_default', false)
                ->update(['is_active' => false]);

            $definitions = $this->defaultCriteriaDefinitions();
            $criteriaModels = [];

            foreach ($definitions as $def) {
                $criterion = Criterion::query()
                    ->where('field', $def['field'])
                    ->orWhere('code', $def['code'])
                    ->first();

                $data = [
                    'code' => $def['code'],
                    'name' => $def['name'],
                    'type' => $def['type'],
                    'field' => $def['field'],
                    'weight' => $weights[$def['code']],
                    'is_default' => true,
                    'is_active' => true,
                    'sort_order' => $def['sort_order'],
                ];

                if ($criterion) {
                    $criterion->update($data);
                } else {
                    $criterion = Criterion::create($data);
                }

                $criteriaModels[] = $criterion;
            }

            // Sinkronisasi nilai spesifikasi kendaraan ke alternative_values.
            $alternatives = Alternative::query()->get();

            foreach ($alternatives as $alternative) {
                foreach ($criteriaModels as $criterion) {
                    $field = $criterion->field;

                    if ($field && $alternative->$field !== null) {
                        AlternativeValue::updateOrCreate(
                            [
                                'alternative_id' => $alternative->id,
                                'criterion_id' => $criterion->id,
                            ],
                            [
                                'value' => (float) $alternative->$field,
                            ]
                        );
                    }
                }
            }

            $state = DecisionState::current();

            $state->update([
                'mode' => 'default',
                'ahp_lambda_max' => $ahpResult['lambda_max'],
                'ahp_ci' => $ahpResult['ci'],
                'ahp_ri' => $ahpResult['ri'],
                'ahp_cr' => $ahpResult['cr'],
                'ahp_is_consistent' => $ahpResult['is_consistent'],
                'ahp_calculated_at' => now(),
                'ahp_details' => $ahpResult,
                'topsis_calculated_at' => null,
            ]);

            return [
                'criteria' => $criteriaModels,
                'state' => $state,
            ];
        });
    }

    /**
     * Mengaktifkan mode Custom dan mengharuskan pengguna
     * melakukan pembobotan AHP sendiri.
     */
    public function activateCustomConfiguration(): DecisionState
    {
        return DB::transaction(function () {
            Criterion::active()->update(['weight' => null]);

            $state = DecisionState::current();

            $state->update([
                'mode' => 'custom',
                'ahp_lambda_max' => null,
                'ahp_ci' => null,
                'ahp_ri' => null,
                'ahp_cr' => null,
                'ahp_is_consistent' => false,
                'ahp_calculated_at' => null,
                'ahp_details' => null,
                'topsis_calculated_at' => null,
            ]);

            return $state;
        });
    }

    /**
     * Sinkronisasi nilai dataset untuk kriteria aktif yang memiliki field.
     */
    public function syncAlternativeDatasetValues(Alternative $alternative): void
    {
        $fieldCriteria = Criterion::active()
            ->whereNotNull('field')
            ->get();

        foreach ($fieldCriteria as $criterion) {
            $field = $criterion->field;

            if ($field && $alternative->$field !== null) {
                AlternativeValue::updateOrCreate(
                    [
                        'alternative_id' => $alternative->id,
                        'criterion_id' => $criterion->id,
                    ],
                    [
                        'value' => (float) $alternative->$field,
                    ]
                );
            }
        }
    }
}
