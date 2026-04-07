<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FundCollection;
use App\Models\Member;
use Illuminate\Support\Facades\Auth;

class FundCollectionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $collections = FundCollection::with('member')->latest()->paginate(15);
        $totalCollections = FundCollection::sum('amount');
        return view('fund-collections.index', compact('collections', 'totalCollections'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $members = Member::all();
        return view('fund-collections.create', compact('members'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'member_id' => 'required|exists:members,id',
            'amount' => 'required|numeric|min:0',
            'type' => 'nullable|string',
            'description' => 'nullable|string',
            'collected_at' => 'nullable|date',
        ]);

        $data['collected_by'] = Auth::id();

        FundCollection::create($data);

        return redirect()->route('fund-collections.index')->with('success', 'Collection recorded.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $collection = FundCollection::with('member', 'collector')->findOrFail($id);
        return view('fund-collections.show', compact('collection'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $collection = FundCollection::findOrFail($id);
        $members = Member::all();
        return view('fund-collections.edit', compact('collection', 'members'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $collection = FundCollection::findOrFail($id);

        $data = $request->validate([
            'member_id' => 'required|exists:members,id',
            'amount' => 'required|numeric|min:0',
            'type' => 'nullable|string',
            'description' => 'nullable|string',
            'collected_at' => 'nullable|date',
        ]);

        $collection->update($data);

        return redirect()->route('fund-collections.index')->with('success', 'Collection updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $collection = FundCollection::findOrFail($id);
        $collection->delete();

        return redirect()->route('fund-collections.index')->with('success', 'Collection deleted.');
    }
}
