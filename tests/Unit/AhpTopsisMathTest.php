<?php

namespace Tests\Unit;

use App\Models\Alternative;
use App\Models\Criterion;
use App\Services\AhpService;
use App\Services\TopsisService;
use PHPUnit\Framework\TestCase;

class AhpTopsisMathTest extends TestCase
{
    public function test_ahp_all_ones_for_four_criteria_produces_equal_weights_of_0_25_and_zero_cr(): void
    {
        $ahp = new AhpService();
        $codes = ['C1', 'C2', 'C3', 'C4'];
        $upper = [
            0 => [1 => '1', 2 => '1', 3 => '1'],
            1 => [2 => '1', 3 => '1'],
            2 => [3 => '1'],
        ];

        $built = $ahp->buildMatrixFromUpperTriangle($codes, $upper);
        $result = $ahp->calculate($codes, $built['matrix']);

        $this->assertTrue($result['is_consistent']);
        $this->assertEqualsWithDelta(4.0, $result['lambda_max'], 1e-6);
        $this->assertEqualsWithDelta(0.0, $result['ci'], 1e-6);
        $this->assertEqualsWithDelta(0.0, $result['cr'], 1e-6);
        $this->assertEqualsWithDelta(1.0, $result['weight_sum'], 1e-6);

        foreach ($result['weights'] as $w) {
            $this->assertEqualsWithDelta(0.25, $w, 1e-6);
        }
    }

    public function test_ahp_reciprocal_generation_and_consistent_calculation(): void
    {
        $ahp = new AhpService();
        $codes = ['C1', 'C2', 'C3'];
        // Consistent-ish matrix: C1 vs C2 = 3, C1 vs C3 = 6, C2 vs C3 = 2
        $upper = [
            0 => [1 => '3', 2 => '6'],
            1 => [2 => '2'],
        ];

        $built = $ahp->buildMatrixFromUpperTriangle($codes, $upper);

        // Verify lower triangle reciprocals
        $this->assertSame('1/3', $built['labels'][1][0]);
        $this->assertSame('1/6', $built['labels'][2][0]);
        $this->assertSame('1/2', $built['labels'][2][1]);
        $this->assertEqualsWithDelta(1.0 / 3.0, $built['matrix'][1][0], 1e-6);

        $result = $ahp->calculate($codes, $built['matrix']);
        $this->assertTrue($result['is_consistent']);
        $this->assertLessThanOrEqual(0.10, $result['cr']);
        $this->assertEqualsWithDelta(1.0, array_sum($result['weights']), 1e-6);
    }

    public function test_ahp_detects_inconsistent_matrix_with_cr_greater_than_0_10(): void
    {
        $ahp = new AhpService();
        $codes = ['C1', 'C2', 'C3'];
        // Intransitive / inconsistent: C1 > C2 (9), C2 > C3 (9), C1 < C3 (1/9)
        $upper = [
            0 => [1 => '9', 2 => '1/9'],
            1 => [2 => '9'],
        ];

        $built = $ahp->buildMatrixFromUpperTriangle($codes, $upper);
        $result = $ahp->calculate($codes, $built['matrix']);

        $this->assertFalse($result['is_consistent']);
        $this->assertGreaterThan(0.10, $result['cr']);
    }

    public function test_topsis_calculation_with_benefit_and_cost_criteria(): void
    {
        $topsis = new TopsisService();

        $c1 = new Criterion(['code' => 'C1', 'name' => 'Harga', 'type' => 'cost', 'weight' => 0.4]);
        $c1->id = 1;
        $c2 = new Criterion(['code' => 'C2', 'name' => 'Jarak', 'type' => 'benefit', 'weight' => 0.6]);
        $c2->id = 2;

        $a1 = new Alternative(['code' => 'A1', 'vehicle_name' => 'Mobil A']);
        $a1->id = 1;
        $a2 = new Alternative(['code' => 'A2', 'vehicle_name' => 'Mobil B']);
        $a2->id = 2;

        // A1: cheaper (300) and farther (400) -> strictly dominates A2 (600, 300)
        // So A1 should achieve V1 = 1.0 and A2 should achieve V2 = 0.0!
        $matrix = [
            1 => [1 => 300.0, 2 => 400.0],
            2 => [1 => 600.0, 2 => 300.0],
        ];

        $result = $topsis->calculate(collect([$a1, $a2]), collect([$c1, $c2]), $matrix);

        $this->assertCount(2, $result['results']);
        $this->assertSame('A1', $result['results'][0]['code']);
        $this->assertSame(1, $result['results'][0]['rank']);
        $this->assertEqualsWithDelta(1.0, $result['results'][0]['preference'], 1e-6);

        $this->assertSame('A2', $result['results'][1]['code']);
        $this->assertSame(2, $result['results'][1]['rank']);
        $this->assertEqualsWithDelta(0.0, $result['results'][1]['preference'], 1e-6);
    }
}
