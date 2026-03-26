<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\FundCollection;
use App\Models\FundSummary;
use App\Models\Member;
use Illuminate\Http\Request;


class DashboardController extends Controller
{
    public function index()
    {
        $collectionsTotal = FundCollection::sum('amount');
        $expensesTotal = Expense::sum('amount');
$balance = FundSummary::first()?->current_balance ?? 0;
        $activeMembers = Member::where('status', 'active')->count();
        $recentCollections = FundCollection::with('member.user')->latest()->take(5)->get();
        $recentExpenses = Expense::latest()->take(5)->get();

        return view('dashboard', compact(
            'collectionsTotal',
            'expensesTotal',
            'balance',
            'activeMembers',
            'recentCollections',
            'recentExpenses'
        ));
    }
}
