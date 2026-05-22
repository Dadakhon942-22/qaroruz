<?php

namespace App\Services;

class AhpService
{
    // Saati's Random Consistency Index table
    private array $riTable = [
        1 => 0.00, 2 => 0.00, 3 => 0.58, 4 => 0.90,
        5 => 1.12, 6 => 1.24, 7 => 1.32, 8 => 1.41,
        9 => 1.45, 10 => 1.49
    ];

    /**
     * Calculate AHP weights from pairwise comparison matrix
     * @param array $matrix - n×n pairwise comparison matrix
     * @return array ['weights' => [], 'consistency_ratio' => float, 'is_consistent' => bool]
     */
    public function calculateWeights(array $matrix): array
    {
        $n = count($matrix);

        // Step 1: Normalize matrix (divide each element by column sum)
        $colSums = array_fill(0, $n, 0);
        foreach ($matrix as $row) {
            foreach ($row as $j => $val) {
                $colSums[$j] += $val;
            }
        }

        $normalized = [];
        foreach ($matrix as $i => $row) {
            foreach ($row as $j => $val) {
                $normalized[$i][$j] = $colSums[$j] > 0 ? $val / $colSums[$j] : 0;
            }
        }

        // Step 2: Priority vector (row averages of normalized matrix)
        $weights = [];
        for ($i = 0; $i < $n; $i++) {
            $weights[$i] = array_sum($normalized[$i]) / $n;
        }

        // Step 3: Consistency check
        $lambdaMax = 0;
        for ($i = 0; $i < $n; $i++) {
            $weightedSum = 0;
            for ($j = 0; $j < $n; $j++) {
                $weightedSum += $matrix[$i][$j] * $weights[$j];
            }
            if ($weights[$i] > 0) {
                $lambdaMax += $weightedSum / $weights[$i];
            }
        }
        $lambdaMax /= $n;

        $ci = ($lambdaMax - $n) / ($n - 1);
        $ri = $this->riTable[$n] ?? 1.49;
        $cr = $ri > 0 ? $ci / $ri : 0;

        return [
            'weights'          => $weights,
            'lambda_max'       => round($lambdaMax, 4),
            'consistency_index' => round($ci, 4),
            'consistency_ratio' => round($cr, 4),
            'is_consistent'    => $cr < 0.10,
        ];
    }

    /**
     * Build pairwise comparison matrix from flat comparisons array
     * @param int $n - number of criteria
     * @param array $comparisons - [['i'=>0,'j'=>1,'value'=>3], ...]
     */
    public function buildMatrix(int $n, array $comparisons): array
    {
        $matrix = array_fill(0, $n, array_fill(0, $n, 1));

        foreach ($comparisons as $comp) {
            $i = $comp['i'];
            $j = $comp['j'];
            $v = $comp['value'];
            $matrix[$i][$j] = $v;
            $matrix[$j][$i] = $v > 0 ? 1 / $v : 1;
        }

        return $matrix;
    }

    /**
     * Score alternatives using AHP weights
     * @param array $weights - criteria weights
     * @param array $scores - [alternative_id => [criteria_id => score]]
     * @return array sorted by score desc
     */
    public function rankAlternatives(array $weights, array $scores): array
    {
        $results = [];
        foreach ($scores as $altId => $criteriaScores) {
            $total = 0;
            foreach ($weights as $critId => $weight) {
                $total += $weight * ($criteriaScores[$critId] ?? 0);
            }
            $results[$altId] = round($total, 6);
        }

        arsort($results);
        $rank = 1;
        $ranked = [];
        foreach ($results as $altId => $score) {
            $ranked[] = ['alternative_id' => $altId, 'score' => $score, 'rank' => $rank++];
        }

        return $ranked;
    }
}