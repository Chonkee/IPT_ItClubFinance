<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Budget;

class BudgetController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $budgets = Budget::latest()->paginate(15);
        $totalBudget = Budget::sum('allocated_amount');

        return view('budgets.index', compact('budgets', 'totalBudget'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('budgets.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category' => 'required|string|max:255',
            'allocated_amount' => 'required|numeric|min:0.01',
            'period' => 'nullable|string|max:50',
            'description' => 'nullable|string|max:1000',
            'academic_year' => 'required|string|max:20',
            'semester' => 'required|in:1,2',
        ]);

        Budget::create($validated);

        return redirect()->route('budgets.index')->with('success', 'Budget created successfully!');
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
        $budget = Budget::findOrFail($id);
        return view('budgets.edit', compact('budget'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Budget $budget)
    {
        $validated = $request->validate([
            'category' => 'required|string|max:255',
            'allocated_amount' => 'required|numeric|min:0.01',
            'period' => 'nullable|string|max:50',
            'description' => 'nullable|string|max:1000',
            'academic_year' => 'required|string|max:20',
            'semester' => 'required|in:1,2',
        ]);

        $budget->update($validated);

        return redirect()->route('budgets.index')->with('success', 'Budget updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Budget $budget)
    {
        $budget->delete();

        return redirect()->route('budgets.index')->with('success', 'Budget deleted successfully!');
    }
}
