<?php

namespace App\Services;

use App\Models\Alternative;
use App\Models\Criteria;
use App\Models\DecisionSession;

class ComparisonService
{
    public function __construct(
        private AhpService $ahp,
        private TopsisService $topsis
    ) {}

    /**
     * Build comparison data for local vs foreign alternatives
     */
    public function buildComparisonReport(DecisionSession $session): array
    {
        $alternatives = $session->alternatives()->with('scores')->get();
        $criteria     = Criteria::where('is_active', true)->get();
        $locale       = app()->getLocale();

        $local   = $alternatives->where('type', 'local');
        $foreign = $alternatives->where('type', 'foreign');

        $criteriaNames = $criteria->mapWithKeys(fn($c) => [
            $c->id => $c->{"name_$locale"} ?? $c->name_uz
        ])->toArray();

        // Build radar chart data
        $radarData = $this->buildRadarData($alternatives, $criteria, $locale);

        // Build criteria-wise comparison
        $criteriaComparison = $this->buildCriteriaComparison($local, $foreign, $criteria, $locale);

        // Rankings
        $rankings = $session->final_rankings ?? [];

        return [
            'session'             => $session,
            'criteria_names'      => $criteriaNames,
            'local_count'         => $local->count(),
            'foreign_count'       => $foreign->count(),
            'radar_data'          => $radarData,
            'criteria_comparison' => $criteriaComparison,
            'rankings'            => $rankings,
            'top_local'           => $local->sortByDesc('pivot.final_score')->first(),
            'top_foreign'         => $foreign->sortByDesc('pivot.final_score')->first(),
        ];
    }

    private function buildRadarData($alternatives, $criteria, string $locale): array
    {
        $labels  = $criteria->map(fn($c) => $c->{"name_$locale"} ?? $c->name_uz)->toArray();
        $datasets = [];

        foreach ($alternatives->take(6) as $alt) {
            $scoreMap = $alt->scores->keyBy('criteria_id');
            $data = $criteria->map(fn($c) => (float)($scoreMap[$c->id]->score ?? 0))->toArray();

            $datasets[] = [
                'label' => $alt->{"title_$locale"} ?? $alt->title_uz,
                'data'  => $data,
                'type'  => $alt->type,
            ];
        }

        return ['labels' => $labels, 'datasets' => $datasets];
    }

    private function buildCriteriaComparison($local, $foreign, $criteria, string $locale): array
    {
        $result = [];
        foreach ($criteria as $crit) {
            $localAvg   = $local->avg(fn($alt) =>
                $alt->scores->firstWhere('criteria_id', $crit->id)?->score ?? 0
            );
            $foreignAvg = $foreign->avg(fn($alt) =>
                $alt->scores->firstWhere('criteria_id', $crit->id)?->score ?? 0
            );

            $result[] = [
                'criteria'    => $crit->{"name_$locale"} ?? $crit->name_uz,
                'local_avg'   => round((float)$localAvg, 2),
                'foreign_avg' => round((float)$foreignAvg, 2),
                'gap'         => round((float)$foreignAvg - (float)$localAvg, 2),
                'winner'      => $localAvg >= $foreignAvg ? 'local' : 'foreign',
            ];
        }
        return $result;
    }
}