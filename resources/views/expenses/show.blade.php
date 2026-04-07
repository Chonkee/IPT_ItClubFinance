@extends('layouts.app')

@section('content')
<div class="p-6">
    <div class="bg-white shadow rounded-lg p-6">
        <h2 class="text-2xl font-bold mb-4">Expense #{{ $expense->id }}</h2>
        <dl class="grid grid-cols-1 gap-4">
            <div>
                <dt class="text-sm font-medium text-gray-500">Category</dt>
                <dd class="mt-1 text-lg text-gray-900">{{ ucfirst($expense->category) }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Amount</dt>
                <dd class="mt-1 text-lg text-red-600">₱{{ number_format($expense->amount, 2) }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Date</dt>
                <dd class="mt-1 text-lg text-gray-900">{{ optional($expense->expense_date)->format('M d, Y') }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Description</dt>
                <dd class="mt-1 text-lg text-gray-700">{{ $expense->description ?? '-' }}</dd>
            </div>
        </dl>

        <div class="mt-6 flex gap-3">
            <a href="{{ route('expenses.edit', $expense) }}" class="px-4 py-2 bg-indigo-600 text-white rounded-lg">Edit</a>
            <a href="{{ route('expenses.index') }}" class="px-4 py-2 bg-gray-100 rounded-lg">Back</a>
        </div>
    </div>
</div>
@endsection
