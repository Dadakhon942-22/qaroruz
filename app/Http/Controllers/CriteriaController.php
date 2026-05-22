<?php
namespace App\Http\Controllers;

use App\Models\Criteria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CriteriaController extends Controller
{
    public function index(Request $request)
    {
        $query = Criteria::query();
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function($qb) use ($q) {
                $qb->where('name_uz','like',"%$q%")->orWhere('name_ru','like',"%$q%")->orWhere('name_en','like',"%$q%");
            });
        }
        if ($request->filled('type'))     $query->where('type', $request->type);
        if ($request->filled('category')) $query->where('category', $request->category);
        $criteria = $query->paginate(20)->withQueryString();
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
            'name_uz'         => 'required|string|max:255',
            'name_ru'         => 'required|string|max:255',
            'name_en'         => 'required|string|max:255',
            'description_uz'  => 'nullable|string',
            'description_ru'  => 'nullable|string',
            'description_en'  => 'nullable|string',
            'category'        => 'required|in:effectiveness,transparency,participation,accountability,efficiency',
            'type'            => 'required|in:benefit,cost',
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