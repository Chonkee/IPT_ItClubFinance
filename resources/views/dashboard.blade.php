@extends('layouts.app')

@section('header', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-gradient-to-r from-blue-400 to-blue-600 text-white p-8 rounded-xl shadow-lg transform hover:scale-105 transition-all">
        <div class="text-4xl font-bold mb-2">₱{{ number_format($collectionsTotal, 2) }}</div>
        <div class="text-lg opacity-90">Total Collections</div>
    </div>
    <div class="bg-gradient-to-r from-red-400 to-red-600 text-white p-8 rounded-xl shadow-lg transform hover:scale-105 transition-all">
        <div class="text-4xl font-bold mb-2">₱{{ number_format($expensesTotal, 2) }}</div>
        <div class="text-lg opacity-90">Total Expenses</div>
    </div>
    <div class="bg-gradient-to-r from-green-400 to-green-600 text-white p-8 rounded-xl shadow-lg transform hover:scale-105 transition-all">
        <div class="text-4xl font-bold mb-2">₱{{ number_format($balance, 2) }}</div>
        <div class="text-lg opacity-90">Net Balance</div>
    </div>
    <div class="bg-gradient-to-r from-purple-400 to-purple-600 text-white p-8 rounded-xl shadow-lg transform hover:scale-105 transition-all">
        <div class="text-4xl font-bold mb-2">{{ $activeMembers }}</div>
        <div class="text-lg opacity-90">Active Members</div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div>
        <h3 class="text-lg font-semibold mb-4">Recent Collections</h3>
        <div class="bg-white shadow rounded-lg">
            <table class="min-w-full divide-y divide-gray-200">
                <thead>
                    <tr>
                        <th class="px-6 py-3 text-left">Member</th>
                        <th class="px-6 py-3 text-left">Amount</th>
                        <th class="px-6 py-3 text-left">Type</th>
                        <th class="px-6 py-3 text-left">Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentCollections as $collection)
                    <tr>
                        <td class="px-6 py-4">{{ $collection->member->user->name ?? 'N/A' }}</td>
                        <td class="px-6 py-4">{{ number_format($collection->amount, 2) }}</td>
                        <td class="px-6 py-4">{{ ucfirst($collection->type) }}</td>
                        <td class="px-6 py-4">{{ $collection->collected_at->format('Y-m-d') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div>
        <h3 class="text-lg font-semibold mb-4">Recent Expenses</h3>
        <div class="bg-white shadow rounded-lg">
            <table class="min-w-full divide-y divide-gray-200">
                <thead>
                    <tr>
                        <th class="px-6 py-3 text-left">Category</th>
                        <th class="px-6 py-3 text-left">Amount</th>
                        <th class="px-6 py-3 text-left">Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentExpenses as $expense)
                    <tr>
                        <td class="px-6 py-4">{{ ucfirst($expense->category) }}</td>
                        <td class="px-6 py-4">{{ number_format($expense->amount, 2) }}</td>
                        <td class="px-6 py-4">{{ $expense->expense_date }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
