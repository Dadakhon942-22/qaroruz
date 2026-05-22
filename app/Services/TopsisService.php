<?php

namespace App\Services;

class TopsisService
{
    /**
     * TOPSIS (Technique for Order of Preference by Similarity to Ideal Solution)
     *
     * @param array $decisionMatrix - [alternative_id => [criteria_id => value]]
     * @param array $weights        - [criteria_id => weight]
     * @param array $types          - [criteria_id => 'benefit'|'cost']
     * @return array ranked alternatives with closeness coefficient
     */
    public function calculate(array $decisionMatrix, array $weights, array $types): array
    {
        $altIds   = array_keys($decisionMatrix);
        $critIds  = array_keys($weights);
        $m        = count($altIds);

        if ($m === 0 || empty($critIds)) {
            return [];
        }

        // Step 1: Normalized decision matrix
        // norm(x_ij) = x_ij / sqrt(sum(x_kj^2))
        $colSqSums = [];
        foreach ($critIds as $cid) {
            $sum = 0;
            foreach ($altIds as $aid) {
                $v = $decisionMatrix[$aid][$cid] ?? 0;
                $sum += $v * $v;
            }
            $colSqSums[$cid] = sqrt($sum);
        }

        $normalized = [];
        foreach ($altIds as $aid) {
            foreach ($critIds as $cid) {
                $denom = $colSqSums[$cid];
                $normalized[$aid][$cid] = $denom > 0
                    ? ($decisionMatrix[$aid][$cid] ?? 0) / $denom
                    : 0;
            }
        }

        // Step 2: Weighted normalized matrix
        $weighted = [];
        foreach ($altIds as $aid) {
            foreach ($critIds as $cid) {
                $weighted[$aid][$cid] = $normalized[$aid][$cid] * ($weights[$cid] ?? 0);
            }
        }

        // Step 3: Ideal best (A+) and ideal worst (A-)
        $idealBest  = [];
        $idealWorst = [];
        foreach ($critIds as $cid) {
            $colVals = array_map(fn($aid) => $weighted[$aid][$cid], $altIds);
            $isBenefit = ($types[$cid] ?? 'benefit') === 'benefit';
            $idealBest[$cid]  = $isBenefit ? max($colVals) : min($colVals);
            $idealWorst[$cid] = $isBenefit ? min($colVals) : max($colVals);
        }

        // Step 4: Euclidean distance to ideal best/worst
        $results = [];
        foreach ($altIds as $aid) {
            $dPlus  = 0;
            $dMinus = 0;
            foreach ($critIds as $cid) {
                $v = $weighted[$aid][$cid];
                $dPlus  += pow($v - $idealBest[$cid], 2);
                $dMinus += pow($v - $idealWorst[$cid], 2);
            }
            $dPlus  = sqrt($dPlus);
            $dMinus = sqrt($dMinus);

            // Step 5: Closeness coefficient
            $cc = ($dPlus + $dMinus) > 0
                ? $dMinus / ($dPlus + $dMinus)
                : 0;

            $results[$aid] = [
                'alternative_id'       => $aid,
                'd_plus'               => round($dPlus, 6),
                'd_minus'              => round($dMinus, 6),
                'closeness_coefficient' => round($cc, 6),
            ];
        }

        // Sort by closeness coefficient descending
        usort($results, fn($a, $b) => $b['closeness_coefficient'] <=> $a['closeness_coefficient']);

        foreach ($results as $i => &$r) {
            $r['rank'] = $i + 1;
        }

        return $results;
    }

    /**
     * Combined AHP+TOPSIS: use AHP weights, then TOPSIS ranking
     */
    public function combinedRanking(array $decisionMatrix, array $ahpWeights, array $types): array
    {
        return $this->calculate($decisionMatrix, $ahpWeights, $types);
    }
}