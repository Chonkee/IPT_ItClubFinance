<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FundCollection;
use App\Models\Member;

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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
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
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
