<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\FundCollection;
use App\Models\FundSummary;
use Illuminate\Http\Request;
use Spatie\LaravelPdf\Facades\Pdf;


class ReportController extends Controller
{
    public function index()
    {
        $collections = FundCollection::sum('amount');
        $expenses = Expense::sum('amount');
        $balance = FundSummary::first()?->current_balance ?? 0;
        $collections_list = FundCollection::latest()->take(10)->get(['type', 'amount', 'collected_at']);
        $expenses_list = Expense::latest()->take(10)->get(['category', 'amount', 'expense_date']);
        $year = now()->year;

        return view('reports.index', compact('collections', 'expenses', 'balance', 'collections_list', 'expenses_list', 'year'));
    }

    public function financialPdf()
    {
        $collections = FundCollection::sum('amount');
        $expenses = Expense::sum('amount');
        $balance = FundSummary::first()?->current_balance ?? 0;
        $collections_list = FundCollection::latest()->take(10)->get(['type', 'amount', 'collected_at']);
        $expenses_list = Expense::latest()->take(10)->get(['category', 'amount', 'expense_date']);
        $year = now()->year;

        $pdf = \Spatie\LaravelPdf\Facades\Pdf::view('pdf.financial_report', compact('collections', 'expenses', 'balance', 'collections_list', 'expenses_list', 'year'))
            ->format('a4')
            ->save(storage_path('app/public/reports/financial_' . date('Y-m-d') . '.pdf'));

        return $pdf->download('itclub-financial-report-' . date('Y-m-d') . '.pdf');
    }
}
