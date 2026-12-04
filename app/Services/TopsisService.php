<?php

namespace App\Services;

use Illuminate\Support\Collection;
use InvalidArgumentException;

class TopsisService
{
    /**
     * Execute full TOPSIS calculation using AHP weights.
     *
     * @param Collection<int, \App\Models\Alternative> $alternatives
     * @param Collection<int, \App\Models\Criterion> $criteria
     * @param array<int, array<int, float>> $decisionMatrix indexed by [$alternativeId][$criterionId]
     */
    public function calculate(Collection $alternatives, Collection $criteria, array $decisionMatrix): array
    {
        if ($alternatives->count() < 2) {
            throw new InvalidArgumentException('Minimal harus terdapat 2 alternatif untuk perhitungan TOPSIS.');
        }

        if ($criteria->count() < 2) {
            throw new InvalidArgumentException('Minimal harus terdapat 2 kriteria untuk perhitungan TOPSIS.');
        }

        $weights = [];
        $types = [];
        $weightSum = 0.0;

        foreach ($criteria as $criterion) {
            if ($criterion->weight === null) {
                throw new InvalidArgumentException("Bobot kriteria {$criterion->code} ({$criterion->name}) belum dihitung melalui AHP.");
            }
            $w = (float) $criterion->weight;
            $weights[$criterion->code] = $w;
            $types[$criterion->code] = $criterion->type;
            $weightSum += $w;
        }

        if (abs($weightSum - 1.0) > 0.01) {
            throw new InvalidArgumentException('Total bobot kriteria harus bernilai 1 (100%). Silakan hitung ulang bobot AHP.');
        }

        // 1. Decision Matrix X
        $matrix = [];
        foreach ($alternatives as $i => $alternative) {
            foreach ($criteria as $criterion) {
                if (!isset($decisionMatrix[$alternative->id][$criterion->id]) || $decisionMatrix[$alternative->id][$criterion->id] === null) {
                    throw new InvalidArgumentException("Nilai alternatif {$alternative->vehicle_name} pada kriteria {$criterion->code} belum diisi.");
                }
                $matrix[$i][$criterion->code] = (float) $decisionMatrix[$alternative->id][$criterion->id];
            }
        }

        // 2. Normalized Matrix R
        $denominators = [];
        $normalized = [];

        foreach ($criteria as $criterion) {
            $code = $criterion->code;
            $sumSquares = 0.0;
            foreach ($matrix as $row) {
                $sumSquares += pow($row[$code], 2);
            }
            $denom = sqrt($sumSquares);
            $denominators[$code] = $denom;

            foreach ($matrix as $i => $row) {
                $normalized[$i][$code] = $denom > 0 ? $row[$code] / $denom : 0.0;
            }
        }

        // 3. Weighted Normalized Matrix Y
        $weighted = [];
        foreach ($normalized as $i => $row) {
            foreach ($criteria as $criterion) {
                $code = $criterion->code;
                $weighted[$i][$code] = $row[$code] * $weights[$code];
            }
        }

        // 4. Positive & Negative Ideal Solutions (A+ and A-)
        $idealPositive = [];
        $idealNegative = [];

        foreach ($criteria as $criterion) {
            $code = $criterion->code;
            $colValues = array_column($weighted, $code);

            if ($types[$code] === 'benefit') {
                $idealPositive[$code] = max($colValues);
                $idealNegative[$code] = min($colValues);
            } else {
                $idealPositive[$code] = min($colValues);
                $idealNegative[$code] = max($colValues);
            }
        }

        // 5. Distances (D+, D-) & Preference Value (V)
        $unsortedResults = [];
        foreach ($alternatives as $i => $alternative) {
            $sumPositive = 0.0;
            $sumNegative = 0.0;

            foreach ($criteria as $criterion) {
                $code = $criterion->code;
                $sumPositive += pow($weighted[$i][$code] - $idealPositive[$code], 2);
                $sumNegative += pow($weighted[$i][$code] - $idealNegative[$code], 2);
            }

            $dPositive = sqrt($sumPositive);
            $dNegative = sqrt($sumNegative);
            $totalDist = $dPositive + $dNegative;

            $preference = $totalDist > 0 ? ($dNegative / $totalDist) : 0.0;

            $unsortedResults[] = [
                'alternative_id' => $alternative->id,
                'code' => $alternative->code ?? ('A' . ($i + 1)),
                'vehicle_name' => $alternative->vehicle_name,
                'd_positive' => $dPositive,
                'd_negative' => $dNegative,
                'preference' => $preference,
                'category' => $this->categorizePreference($preference),
            ];
        }

        // 6. Ranking
        $results = $unsortedResults;
        usort($results, function ($a, $b) {
            $cmp = $b['preference'] <=> $a['preference'];
            if ($cmp !== 0) {
                return $cmp;
            }
            $cmpNeg = $b['d_negative'] <=> $a['d_negative'];
            if ($cmpNeg !== 0) {
                return $cmpNeg;
            }
            return strcmp($a['code'], $b['code']);
        });

        foreach ($results as $rankIndex => &$item) {
            $item['rank'] = $rankIndex + 1;
        }
        unset($item);

        return [
            'matrix' => $matrix,
            'denominators' => $denominators,
            'normalized' => $normalized,
            'weighted' => $weighted,
            'ideal_positive' => $idealPositive,
            'ideal_negative' => $idealNegative,
            'unsorted_results' => $unsortedResults,
            'results' => $results,
            'weights' => $weights,
            'types' => $types,
        ];
    }

    private function categorizePreference(float $preference): string
    {
        if ($preference >= 0.80) {
            return 'Sangat Direkomendasikan';
        }
        if ($preference >= 0.60) {
            return 'Direkomendasikan';
        }
        if ($preference >= 0.40) {
            return 'Cukup Direkomendasikan';
        }

        return 'Kurang Direkomendasikan';
    }
}
