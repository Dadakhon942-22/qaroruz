<?php
namespace App\Http\Controllers;

use App\Models\Alternative;
use App\Models\AlternativeScore;
use App\Models\Criteria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AlternativeController extends Controller
{
    public function index(Request $request)
    {
        $query = Alternative::with('scores');
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function($qb) use ($q) {
                $qb->where('title_uz','like',"%$q%")->orWhere('title_ru','like',"%$q%")->orWhere('title_en','like',"%$q%");
            });
        }
        if ($request->filled('type')) $query->where('type', $request->type);
        $alternatives = $query->paginate(15)->withQueryString();
        return view('alternatives.index', compact('alternatives'));
    }

    public function create()
    {
        $criteria = Criteria::where('is_active', true)->get();
        return view('alternatives.create', compact('criteria'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title_uz'       => 'required|string|max:255',
            'title_ru'       => 'required|string|max:255',
            'title_en'       => 'required|string|max:255',
            'description_uz' => 'nullable|string',
            'description_ru' => 'nullable|string',
            'description_en' => 'nullable|string',
            'type'           => 'required|in:local,foreign',
            'country'        => 'nullable|string|max:100',
            'region'         => 'nullable|string|max:100',
            'year'           => 'nullable|integer|min:1990|max:2030',
            'source_url'     => 'nullable|url',
        ]);
        $data['created_by'] = Auth::id();
        $alt = Alternative::create($data);

        if ($request->has('scores')) {
            foreach ($request->scores as $criteriaId => $score) {
                if ($score !== null && $score !== '') {
                    AlternativeScore::updateOrCreate(
                        ['alternative_id' => $alt->id, 'criteria_id' => $criteriaId],
                        ['score' => (float)$score, 'scored_by' => Auth::id()]
                    );
                }
            }
        }
        return redirect()->route('alternatives.index')->with('success', 'Muqobil qo\'shildi');
    }

    public function show(Alternative $alternative)
    {
        $alternative->load('scores.criteria');
        $criteria = Criteria::where('is_active', true)->get();
        return view('alternatives.show', compact('alternative', 'criteria'));
    }

    public function edit(Alternative $alternative)
    {
        $criteria = Criteria::where('is_active', true)->get();
        $scores   = $alternative->scores->keyBy('criteria_id');
        return view('alternatives.edit', compact('alternative', 'criteria', 'scores'));
    }

    public function update(Request $request, Alternative $alternative)
    {
        $data = $request->validate([
            'title_uz'       => 'required|string|max:255',
            'title_ru'       => 'required|string|max:255',
            'title_en'       => 'required|string|max:255',
            'description_uz' => 'nullable|string',
            'description_ru' => 'nullable|string',
            'description_en' => 'nullable|string',
            'type'           => 'required|in:local,foreign',
            'country'        => 'nullable|string|max:100',
            'region'         => 'nullable|string|max:100',
            'year'           => 'nullable|integer|min:1990|max:2030',
            'source_url'     => 'nullable|url',
        ]);
        $alternative->update($data);

        if ($request->has('scores')) {
            foreach ($request->scores as $criteriaId => $score) {
                if ($score !== null && $score !== '') {
                    AlternativeScore::updateOrCreate(
                        ['alternative_id' => $alternative->id, 'criteria_id' => $criteriaId],
                        ['score' => (float)$score, 'scored_by' => Auth::id()]
                    );
                }
            }
        }
        return redirect()->route('alternatives.index')->with('success', 'Muqobil yangilandi');
    }

    public function destroy(Alternative $alternative)
    {
        $alternative->delete();
        return redirect()->route('alternatives.index')->with('success', 'Muqobil o\'chirildi');
    }

    public function storeScores(Request $request, Alternative $alternative)
    {
        $request->validate(['scores' => 'required|array']);
        foreach ($request->scores as $criteriaId => $score) {
            AlternativeScore::updateOrCreate(
                ['alternative_id' => $alternative->id, 'criteria_id' => $criteriaId],
                ['score' => (float)$score, 'scored_by' => Auth::id()]
            );
        }
        return back()->with('success', 'Ballar saqlandi');
    }
}