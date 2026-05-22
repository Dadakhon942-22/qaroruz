<?php
namespace App\Http\Controllers;

use App\Models\{Criteria, Alternative, AlternativeScore};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// ─── Criteria Controller ────────────────────────────────────────────────────
class CriteriaController extends Controller
{
    public function index()
    {
        $criteria = Criteria::orderBy('category')->orderBy('id')->paginate(15);
        return view('criteria.index', compact('criteria'));
    }

    public function create() { return view('criteria.create'); }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name_uz'         => 'required|string|max:255',
            'name_ru'         => 'required|string|max:255',
            'name_en'         => 'required|string|max:255',
            'description_uz'  => 'nullable|string',
            'description_ru'  => 'nullable|string',
            'description_en'  => 'nullable|string',
            'category'        => 'required|in:effectiveness,transparency,participation,accountability,efficiency',
            'type'            => 'required|in:benefit,cost',
        ]);
        $data['created_by'] = Auth::id();
        Criteria::create($data);
        return redirect()->route('criteria.index')->with('success', 'Mezon qo\'shildi');
    }

    public function edit(Criteria $criteria) { return view('criteria.edit', compact('criteria')); }

    public function update(Request $request, Criteria $criteria)
    {
        $data = $request->validate([
            'name_uz'  => 'required|string|max:255',
            'name_ru'  => 'required|string|max:255',
            'name_en'  => 'required|string|max:255',
            'category' => 'required',
            'type'     => 'required|in:benefit,cost',
        ]);
        $criteria->update($data);
        return redirect()->route('criteria.index')->with('success', 'Mezon yangilandi');
    }

    public function destroy(Criteria $criteria)
    {
        $criteria->delete();
        return redirect()->route('criteria.index')->with('success', 'Mezon o\'chirildi');
    }

    public function toggle(Criteria $criteria)
    {
        $criteria->update(['is_active' => !$criteria->is_active]);
        return back()->with('success', 'Holat o\'zgartirildi');
    }
}

// ─── Alternative Controller ─────────────────────────────────────────────────
class AlternativeController extends Controller
{
    public function index()
    {
        $alternatives = Alternative::orderBy('type')->orderBy('id')->paginate(15);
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

        // Store scores if provided
        if ($request->has('scores')) {
            foreach ($request->scores as $criteriaId => $score) {
                AlternativeScore::updateOrCreate(
                    ['alternative_id' => $alt->id, 'criteria_id' => $criteriaId],
                    ['score' => $score, 'scored_by' => Auth::id()]
                );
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
            'title_uz'   => 'required|string|max:255',
            'title_ru'   => 'required|string|max:255',
            'title_en'   => 'required|string|max:255',
            'type'       => 'required|in:local,foreign',
            'country'    => 'nullable|string|max:100',
            'region'     => 'nullable|string|max:100',
            'year'       => 'nullable|integer',
            'source_url' => 'nullable|url',
        ]);
        $alternative->update($data);

        if ($request->has('scores')) {
            foreach ($request->scores as $criteriaId => $score) {
                AlternativeScore::updateOrCreate(
                    ['alternative_id' => $alternative->id, 'criteria_id' => $criteriaId],
                    ['score' => $score, 'scored_by' => Auth::id()]
                );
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
