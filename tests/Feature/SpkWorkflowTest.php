<?php

namespace Tests\Feature;

use App\Models\Alternative;
use App\Models\Criterion;
use App\Models\DecisionState;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SpkWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private function seedDefaultAlternatives(int $count = 3): void
    {
        $samples = [
            ['vehicle_name' => 'VinFast VF 5', 'vehicle_price' => 323.17, 'battery_capacity' => 29.60, 'range_km' => 260, 'horsepower' => 94, 'seating_capacity' => 5, 'charging_time' => 30],
            ['vehicle_name' => 'Neta V-II', 'vehicle_price' => 299.00, 'battery_capacity' => 40.70, 'range_km' => 401, 'horsepower' => 94, 'seating_capacity' => 5, 'charging_time' => 30],
            ['vehicle_name' => 'BYD Dolphin', 'vehicle_price' => 425.00, 'battery_capacity' => 44.90, 'range_km' => 410, 'horsepower' => 95, 'seating_capacity' => 5, 'charging_time' => 30],
        ];

        for ($i = 0; $i < min($count, count($samples)); $i++) {
            Alternative::create(array_merge($samples[$i], [
                'code' => 'A' . ($i + 1),
                'is_default' => true,
                'is_selected' => true,
            ]));
        }
    }

    public function test_dashboard_and_setup_pages_display_revised_minimalist_ev_theme(): void
    {
        $this->seedDefaultAlternatives(3);

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Sistem Pendukung Keputusan Pemilihan Mobil Listrik')
            ->assertDontSee('Mobil Listrik Terbaik')
            ->assertSee('Gunakan Perhitungan')
            ->assertSee('Gunakan Data Default')
            ->assertSee('Atur Perhitungan Sendiri');

        $this->get(route('setup.index'))
            ->assertOk()
            ->assertSee('Gunakan Data Default')
            ->assertSee('Atur Perhitungan Sendiri');
    }

    public function test_default_mode_flow_with_custom_alternative_added(): void
    {
        $this->seedDefaultAlternatives(3);

        $this->post(route('setup.default'))
            ->assertRedirect(route('alternatives.index'));

        $state = DecisionState::current();
        $this->assertSame('default', $state->mode);
        $this->assertTrue($state->ahp_is_consistent);
        $this->assertLessThanOrEqual(0.10, $state->ahp_cr);

        $activeCriteria = Criterion::active()->get();
        $this->assertCount(6, $activeCriteria);
        $this->assertEqualsWithDelta(1.0, (float) $activeCriteria->sum('weight'), 1e-6);

        // Add custom alternative in default mode
        $this->post(route('alternatives.store'), [
            'vehicle_name' => 'Hyundai Ioniq 5',
        ])->assertRedirect(route('alternatives.index'));

        $customAlt = Alternative::query()->where('vehicle_name', 'Hyundai Ioniq 5')->first();
        $this->assertNotNull($customAlt);
        $this->assertSame('A4', $customAlt->code);
        $this->assertTrue($customAlt->is_selected);

        // Before filling values for A4, ranking/topsis redirects to matrix input
        $this->get(route('ranking.index'))
            ->assertRedirect(route('alternatives.values'));

        $selectedAlts = Alternative::selected()->get();
        $values = [];
        foreach ($selectedAlts as $alt) {
            foreach ($activeCriteria as $crit) {
                $field = $crit->field;
                $values[$alt->id][$crit->id] = $alt->$field ?? match ($crit->code) {
                    'C1' => 750,
                    'C2' => 72.6,
                    'C3' => 451,
                    'C4' => 214,
                    'C5' => 5,
                    'C6' => 18,
                };
            }
        }

        $this->post(route('alternatives.values.store'), ['values' => $values])
            ->assertRedirect(route('ranking.index'));

        $this->get(route('ranking.index'))
            ->assertOk()
            ->assertSee('Rekomendasi Mobil Listrik')
            ->assertSee('Hyundai Ioniq 5')
            ->assertSee('AHP–TOPSIS');

        $this->get(route('topsis.index'))
            ->assertOk()
            ->assertSee('Matriks Keputusan');

        $this->get(route('ranking.export'))
            ->assertOk();
    }

    public function test_custom_mode_question_based_ahp_consistency_gate_and_ranking_flow(): void
    {
        $this->post(route('setup.custom'))
            ->assertRedirect(route('criteria.index'));

        $this->post(route('criteria.custom.store'), ['name' => 'Biaya Operasional', 'type' => 'cost'])
            ->assertRedirect(route('criteria.index'));
        $this->post(route('criteria.custom.store'), ['name' => 'Jarak Tempuh', 'type' => 'benefit'])
            ->assertRedirect(route('criteria.index'));
        $this->post(route('criteria.custom.store'), ['name' => 'Kenyamanan', 'type' => 'benefit'])
            ->assertRedirect(route('criteria.index'));
        $this->post(route('criteria.custom.store'), ['name' => 'Kriteria Sementara', 'type' => 'benefit'])
            ->assertRedirect(route('criteria.index'));

        $c4 = Criterion::query()->where('code', 'C4')->firstOrFail();
        $c3 = Criterion::query()->where('code', 'C3')->firstOrFail();
        $this->put(route('criteria.update', $c3), ['name' => 'Kenyamanan Kabin', 'type' => 'benefit'])
            ->assertRedirect(route('criteria.index'));
        $this->delete(route('criteria.destroy', $c4))
            ->assertRedirect(route('criteria.index'));

        $criteria = Criterion::active()->get();
        $this->assertCount(3, $criteria);
        $this->assertSame('Kenyamanan Kabin', $criteria[2]->name);

        // Question-based AHP page must NOT show matrix table or numeric Saaty labels in text
        $this->get(route('ahp.index'))
            ->assertOk()
            ->assertSee('Pertanyaan 1 dari 3')
            ->assertSee('Mana yang lebih penting menurut Anda?')
            ->assertSee('sedikit lebih penting daripada')
            ->assertDontSee('Matriks Perbandingan Berpasangan')
            ->assertDontSee('Lambda Maksimum');

        // Submit INCONSISTENT AHP answers (CR > 0.10)
        $this->post(route('ahp.calculate'), [
            'comparisons' => [
                $criteria[0]->id => [
                    $criteria[1]->id => '9',
                    $criteria[2]->id => '1/9',
                ],
                $criteria[1]->id => [
                    $criteria[2]->id => '9',
                ],
            ],
        ])->assertRedirect(route('ahp.index'));

        $state = DecisionState::current()->fresh();
        $this->assertFalse($state->ahp_is_consistent);
        $this->assertGreaterThan(0.10, $state->ahp_cr);

        $this->get(route('ahp.index'))
            ->assertOk()
            ->assertSee('Belum Konsisten')
            ->assertSee('Atur Ulang Perbandingan');

        // Blocked from alternatives & ranking when inconsistent
        $this->get(route('alternatives.index'))->assertRedirect(route('ahp.index'));
        $this->get(route('ranking.index'))->assertRedirect(route('ahp.index'));

        // Submit CONSISTENT AHP answers (all equal)
        $this->post(route('ahp.calculate'), [
            'comparisons' => [
                $criteria[0]->id => [
                    $criteria[1]->id => '1',
                    $criteria[2]->id => '1',
                ],
                $criteria[1]->id => [
                    $criteria[2]->id => '1',
                ],
            ],
        ])->assertRedirect(route('ahp.index'));

        $state = DecisionState::current()->fresh();
        $this->assertTrue($state->ahp_is_consistent);
        $this->assertEqualsWithDelta(0.0, $state->ahp_cr, 1e-6);

        $this->get(route('ahp.index'))
            ->assertOk()
            ->assertSee('Konsisten')
            ->assertSee('Total Bobot')
            ->assertSee('Lanjutkan ke Alternatif');

        $criteria = Criterion::active()->get();
        $this->assertEqualsWithDelta(1.0, (float) $criteria->sum('weight'), 1e-6);

        // Add custom alternatives (A1, A2)
        $this->post(route('alternatives.mode', 'custom'))->assertRedirect(route('alternatives.index'));
        $this->post(route('alternatives.store'), ['vehicle_name' => 'Mobil Listrik Alpha']);
        $this->post(route('alternatives.store'), ['vehicle_name' => 'Mobil Listrik Beta']);

        $alts = Alternative::selected()->get();
        $this->assertCount(2, $alts);

        $values = [
            $alts[0]->id => [
                $criteria[0]->id => 100,
                $criteria[1]->id => 500,
                $criteria[2]->id => 90,
            ],
            $alts[1]->id => [
                $criteria[0]->id => 200,
                $criteria[1]->id => 300,
                $criteria[2]->id => 70,
            ],
        ];

        $this->post(route('alternatives.values.store'), ['values' => $values])
            ->assertRedirect(route('ranking.index'));

        $this->get(route('ranking.index'))
            ->assertOk()
            ->assertSee('Rekomendasi Mobil Listrik')
            ->assertSee('Mobil Listrik Alpha')
            ->assertSee('1.000000');
    }

    public function test_changing_criteria_count_resizes_ahp_questions_and_invalidates_prior_ahp(): void
    {
        $this->post(route('setup.custom'));
        $this->post(route('criteria.custom.store'), ['name' => 'Kriteria 1', 'type' => 'benefit']);
        $this->post(route('criteria.custom.store'), ['name' => 'Kriteria 2', 'type' => 'cost']);
        $this->post(route('criteria.custom.store'), ['name' => 'Kriteria 3', 'type' => 'benefit']);

        $criteria = Criterion::active()->get();
        $this->post(route('ahp.calculate'), [
            'comparisons' => [
                $criteria[0]->id => [$criteria[1]->id => '3', $criteria[2]->id => '5'],
                $criteria[1]->id => [$criteria[2]->id => '3'],
            ],
        ])->assertRedirect(route('ahp.index'));

        $this->assertTrue(DecisionState::current()->fresh()->ahp_is_consistent);

        // Add 4th criterion -> 4*(4-1)/2 = 6 questions
        $this->post(route('criteria.custom.store'), ['name' => 'Kriteria 4', 'type' => 'benefit']);

        $state = DecisionState::current()->fresh();
        $this->assertFalse($state->ahp_is_consistent);
        $this->assertNull($state->ahp_cr);

        $this->get(route('ahp.index'))
            ->assertOk()
            ->assertSee('Pertanyaan 1 dari 6');

        $criteria4 = Criterion::active()->get();
        $this->assertCount(4, $criteria4);
        $this->post(route('ahp.calculate'), [
            'comparisons' => [
                $criteria4[0]->id => [$criteria4[1]->id => '1', $criteria4[2]->id => '1', $criteria4[3]->id => '1'],
                $criteria4[1]->id => [$criteria4[2]->id => '1', $criteria4[3]->id => '1'],
                $criteria4[2]->id => [$criteria4[3]->id => '1'],
            ],
        ])->assertRedirect(route('ahp.index'));

        $criteria4 = Criterion::active()->get();
        foreach ($criteria4 as $c) {
            $this->assertEqualsWithDelta(0.25, (float) $c->weight, 1e-6);
        }
    }

    public function test_decision_matrix_rejects_empty_and_all_zero_columns(): void
    {
        $this->seedDefaultAlternatives(2);
        $this->post(route('setup.default'));

        $alts = Alternative::selected()->get();
        $criteria = Criterion::active()->get();

        $this->post(route('alternatives.values.store'), ['values' => []])
            ->assertSessionHasErrors();

        $values = [];
        foreach ($alts as $alt) {
            foreach ($criteria as $crit) {
                $values[$alt->id][$crit->id] = $crit->code === 'C1' ? 0 : 10;
            }
        }

        $this->post(route('alternatives.values.store'), ['values' => $values])
            ->assertSessionHasErrors('values');
    }
}
