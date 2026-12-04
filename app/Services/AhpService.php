<?php

namespace App\Services;

use InvalidArgumentException;

class AhpService
{
    private const RANDOM_INDEX = [
        1 => 0.00,
        2 => 0.00,
        3 => 0.58,
        4 => 0.90,
        5 => 1.12,
        6 => 1.24,
        7 => 1.32,
        8 => 1.41,
        9 => 1.45,
        10 => 1.49,
        11 => 1.51,
        12 => 1.48,
        13 => 1.56,
        14 => 1.57,
        15 => 1.59,
    ];

    public function saatyScaleMap(): array
    {
        return [
            '9' => 9.0,
            '8' => 8.0,
            '7' => 7.0,
            '6' => 6.0,
            '5' => 5.0,
            '4' => 4.0,
            '3' => 3.0,
            '2' => 2.0,
            '1' => 1.0,
            '1/2' => 1.0 / 2.0,
            '1/3' => 1.0 / 3.0,
            '1/4' => 1.0 / 4.0,
            '1/5' => 1.0 / 5.0,
            '1/6' => 1.0 / 6.0,
            '1/7' => 1.0 / 7.0,
            '1/8' => 1.0 / 8.0,
            '1/9' => 1.0 / 9.0,
        ];
    }

    public function saatyOptions(): array
    {
        return [
            ['label' => '9', 'text' => '9 — Mutlak lebih penting'],
            ['label' => '8', 'text' => '8 — Sangat mutlak lebih penting'],
            ['label' => '7', 'text' => '7 — Sangat lebih penting'],
            ['label' => '6', 'text' => '6 — Kuat hingga sangat penting'],
            ['label' => '5', 'text' => '5 — Lebih penting'],
            ['label' => '4', 'text' => '4 — Cukup hingga lebih penting'],
            ['label' => '3', 'text' => '3 — Sedikit lebih penting'],
            ['label' => '2', 'text' => '2 — Sama hingga sedikit lebih penting'],
            ['label' => '1', 'text' => '1 — Sama penting'],
            ['label' => '1/2', 'text' => '1/2 — Sedikit kurang penting'],
            ['label' => '1/3', 'text' => '1/3 — Kurang penting (1/3)'],
            ['label' => '1/4', 'text' => '1/4 — Cukup kurang penting (1/4)'],
            ['label' => '1/5', 'text' => '1/5 — Jauh kurang penting (1/5)'],
            ['label' => '1/6', 'text' => '1/6 — Kuat kurang penting (1/6)'],
            ['label' => '1/7', 'text' => '1/7 — Sangat kurang penting (1/7)'],
            ['label' => '1/8', 'text' => '1/8 — Sangat mutlak kurang penting (1/8)'],
            ['label' => '1/9', 'text' => '1/9 — Mutlak kurang penting (1/9)'],
        ];
    }

    public function pairComparisonOptions(string $leftName, string $rightName): array
    {
        return [
            ['value' => '1', 'text' => "Sama penting ({$leftName} dan {$rightName})"],
            ['value' => '3', 'text' => "{$leftName} sedikit lebih penting daripada {$rightName}"],
            ['value' => '5', 'text' => "{$leftName} lebih penting daripada {$rightName}"],
            ['value' => '7', 'text' => "{$leftName} sangat lebih penting daripada {$rightName}"],
            ['value' => '9', 'text' => "{$leftName} mutlak lebih penting daripada {$rightName}"],
            ['value' => '1/3', 'text' => "{$rightName} sedikit lebih penting daripada {$leftName}"],
            ['value' => '1/5', 'text' => "{$rightName} lebih penting daripada {$leftName}"],
            ['value' => '1/7', 'text' => "{$rightName} sangat lebih penting daripada {$leftName}"],
            ['value' => '1/9', 'text' => "{$rightName} mutlak lebih penting daripada {$leftName}"],
        ];
    }

    public function normalizeToNaturalOption(string $label): string
    {
        return match (trim($label)) {
            '2' => '3',
            '4' => '5',
            '6' => '7',
            '8' => '9',
            '1/2' => '1/3',
            '1/4' => '1/5',
            '1/6' => '1/7',
            '1/8' => '1/9',
            default => array_key_exists(trim($label), $this->saatyScaleMap())
                ? trim($label)
                : '1',
        };
    }

    public function parseRatio(string $label): float
    {
        $map = $this->saatyScaleMap();
        $clean = trim($label);

        if (!isset($map[$clean])) {
            throw new InvalidArgumentException("Skala Saaty tidak valid: {$label}");
        }

        return $map[$clean];
    }

    public function reciprocalLabel(string $label): string
    {
        $clean = trim($label);

        if ($clean === '1') {
            return '1';
        }

        if (str_starts_with($clean, '1/')) {
            return substr($clean, 2);
        }

        return '1/' . $clean;
    }

    public function getRandomIndex(int $n): float
    {
        if ($n <= 2) {
            return 0.0;
        }

        return self::RANDOM_INDEX[$n] ?? 1.59;
    }

    /**
     * Membulatkan bobot agar total tepat 1.000000.
     */
    public function roundWeightsToSumOne(array $weights, int $precision = 6): array
    {
        if (empty($weights)) {
            return [];
        }

        $scale = (int) pow(10, $precision);
        $floored = [];
        $remainders = [];

        foreach ($weights as $idx => $weight) {
            $scaled = $weight * $scale;
            $floored[$idx] = (int) floor($scaled + 1e-12);
            $remainders[$idx] = $scaled - $floored[$idx];
        }

        $diff = $scale - array_sum($floored);

        if ($diff > 0) {
            arsort($remainders);

            foreach (array_keys($remainders) as $idx) {
                if ($diff <= 0) {
                    break;
                }

                $floored[$idx]++;
                $diff--;
            }
        } elseif ($diff < 0) {
            asort($remainders);

            foreach (array_keys($remainders) as $idx) {
                if ($diff >= 0) {
                    break;
                }

                if ($floored[$idx] > 0) {
                    $floored[$idx]--;
                    $diff++;
                }
            }
        }

        $result = [];

        foreach ($floored as $idx => $value) {
            $result[$idx] = round($value / $scale, $precision);
        }

        return $result;
    }

    /**
     * Membentuk matriks perbandingan berpasangan.
     */
    public function buildMatrixFromUpperTriangle(
        array $criteriaCodes,
        array $upperTriangleLabels
    ): array {
        $n = count($criteriaCodes);
        $matrix = [];
        $labels = [];

        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                if ($i === $j) {
                    $labels[$i][$j] = '1';
                    $matrix[$i][$j] = 1.0;
                } elseif ($i < $j) {
                    $label = $upperTriangleLabels[$i][$j] ?? '1';
                    $value = $this->parseRatio($label);

                    $labels[$i][$j] = trim($label);
                    $matrix[$i][$j] = $value;
                } else {
                    $upperLabel = $labels[$j][$i];

                    $labels[$i][$j] = $this->reciprocalLabel($upperLabel);
                    $matrix[$i][$j] = 1.0 / $matrix[$j][$i];
                }
            }
        }

        return [
            'matrix' => $matrix,
            'labels' => $labels,
        ];
    }

    /**
     * Menghitung eigenvector menggunakan metode Power Iteration.
     */
    private function calculateEigenvector(array $matrix, int $n): array
    {
        $weights = array_fill(0, $n, 1.0 / $n);

        $maxIterations = 10000;
        $tolerance = 1e-12;

        for ($iteration = 0; $iteration < $maxIterations; $iteration++) {
            $nextWeights = array_fill(0, $n, 0.0);

            // Perkalian matriks A dengan vektor bobot.
            for ($i = 0; $i < $n; $i++) {
                for ($j = 0; $j < $n; $j++) {
                    $nextWeights[$i] += $matrix[$i][$j] * $weights[$j];
                }
            }

            // Normalisasi vektor agar jumlah bobot = 1.
            $total = array_sum($nextWeights);

            if ($total <= 0) {
                throw new InvalidArgumentException(
                    'Gagal menghitung eigenvector AHP.'
                );
            }

            for ($i = 0; $i < $n; $i++) {
                $nextWeights[$i] /= $total;
            }

            // Pemeriksaan konvergensi.
            $difference = 0.0;

            for ($i = 0; $i < $n; $i++) {
                $difference = max(
                    $difference,
                    abs($nextWeights[$i] - $weights[$i])
                );
            }

            $weights = $nextWeights;

            if ($difference < $tolerance) {
                break;
            }
        }

        return $weights;
    }

    /**
     * Perhitungan AHP menggunakan metode Eigenvector.
     */
    public function calculate(array $criteriaCodes, array $matrix): array
    {
        $n = count($criteriaCodes);

        if ($n < 1) {
            throw new InvalidArgumentException(
                'Minimal harus terdapat 1 kriteria untuk perhitungan AHP.'
            );
        }

        // 1. Jumlah setiap kolom matriks.
        $columnSums = array_fill(0, $n, 0.0);

        for ($j = 0; $j < $n; $j++) {
            for ($i = 0; $i < $n; $i++) {
                $columnSums[$j] += (float) $matrix[$i][$j];
            }
        }

        // 2. Normalisasi matriks.
        $normalizedMatrix = [];

        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $normalizedMatrix[$i][$j] = $columnSums[$j] > 0
                    ? $matrix[$i][$j] / $columnSums[$j]
                    : 0.0;
            }
        }

        // 3. Menghitung bobot prioritas menggunakan eigenvector.
        $rawWeights = $this->calculateEigenvector($matrix, $n);

        // 4. Pembulatan bobot agar total tepat 1.
        $weights = $this->roundWeightsToSumOne($rawWeights, 6);

        // 5. Menghitung Weighted Sum Vector (A x W).
        $weightedSumVector = [];

        for ($i = 0; $i < $n; $i++) {
            $sum = 0.0;

            for ($j = 0; $j < $n; $j++) {
                $sum += $matrix[$i][$j] * $rawWeights[$j];
            }

            $weightedSumVector[$i] = $sum;
        }

        // 6. Menghitung Consistency Vector.
        $consistencyVector = [];

        for ($i = 0; $i < $n; $i++) {
            $consistencyVector[$i] = $rawWeights[$i] > 0
                ? $weightedSumVector[$i] / $rawWeights[$i]
                : 0.0;
        }

        // 7. Lambda Max.
        $lambdaMax = array_sum($consistencyVector) / $n;

        // 8. Consistency Index.
        $ci = $n > 1
            ? ($lambdaMax - $n) / ($n - 1)
            : 0.0;

        $ci = max(0.0, $ci);

        // 9. Consistency Ratio.
        $ri = $this->getRandomIndex($n);
        $cr = $ri > 0 ? $ci / $ri : 0.0;

        $isConsistent = $cr <= 0.10 + 1e-9;

        return [
            'n' => $n,
            'criteria_codes' => array_values($criteriaCodes),
            'matrix' => $matrix,
            'column_sums' => $columnSums,
            'normalized_matrix' => $normalizedMatrix,
            'raw_weights' => $rawWeights,
            'weights' => $weights,
            'weight_sum' => array_sum($weights),
            'weighted_sum_vector' => $weightedSumVector,
            'consistency_vector' => $consistencyVector,
            'lambda_max' => $lambdaMax,
            'ci' => $ci,
            'ri' => $ri,
            'cr' => $cr,
            'is_consistent' => $isConsistent,
        ];
    }
    /**
     * Memberikan saran alternatif perbandingan berdasarkan pilihan Skala Saaty
     * yang menghasilkan penurunan CR paling besar untuk setiap pasangan.
     */
    public function suggestComparisonsToReview(
        array $criteriaCodes,
        array $matrix,
        array $criteriaNames,
        array $labels
    ): array {
        $n = count($criteriaCodes);
        $currentResult = $this->calculate($criteriaCodes, $matrix);
        $currentCr = $currentResult['cr'];
        $suggestions = [];

        for ($i = 0; $i < $n; $i++) {
            for ($j = $i + 1; $j < $n; $j++) {
                $bestCandidate = null;

                $options = $this->pairComparisonOptions(
                    $criteriaNames[$i],
                    $criteriaNames[$j]
                );

                foreach ($options as $option) {
                    $candidateLabel = $option['value'];
                    $candidateValue = $this->parseRatio($candidateLabel);

                    if (abs($candidateValue - $matrix[$i][$j]) < 1e-12) {
                        continue;
                    }

                    $testMatrix = $matrix;
                    $testMatrix[$i][$j] = $candidateValue;
                    $testMatrix[$j][$i] = 1.0 / $candidateValue;

                    $testResult = $this->calculate($criteriaCodes, $testMatrix);
                    $improvement = $currentCr - $testResult['cr'];

                    if (
                        $improvement > 0.0001 &&
                        ($bestCandidate === null || $testResult['cr'] < $bestCandidate['candidate_cr'])
                    ) {
                        $bestCandidate = [
                            'criterion_a' => $criteriaNames[$i],
                            'criterion_b' => $criteriaNames[$j],
                            'comparison_label' => $labels[$i][$j],
                            'recommended_label' => $candidateLabel,
                            'candidate_cr' => $testResult['cr'],
                            'improvement' => $improvement,
                        ];
                    }
                }

                if ($bestCandidate !== null) {
                    $suggestions[] = $bestCandidate;
                }
            }
        }

        usort($suggestions, function ($a, $b) {
            return $b['improvement'] <=> $a['improvement'];
        });

        return array_slice($suggestions, 0, 3);
    }
}
