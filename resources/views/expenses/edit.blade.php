<xai:artifact identifier="expenses-edit" type="text/html" title="Expenses Edit View">
@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-200 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-2xl mx-auto">
        <div class="bg-white shadow-2xl rounded-3xl overflow-hidden">
            <div class="bg-gradient-to-r from-indigo-500 to-indigo-600 px-8 py-8">
                <div class="flex items-center">
                    <svg class="w-12 h-12 text-white mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                    <div>
                        <h1 class="text-3xl font-bold text-white">Edit Expense</h1>
                        <p class="text-indigo-100">#{{ $expense->id }} - {{ ucfirst($expense->category) }}</p>
                    </div>
                </div>
            </div>

            <div class="p-8">
                <form method="POST" action="{{ route('expenses.update', $expense) }}">
                    @csrf @method('PUT')

                    <!-- Category -->
                    <div class="mb-6">
                        <label for="category" class="block text-sm font-semibold text-gray-700 mb-3">Category <span class="text-red-500">*</span></label>
                        <select id="category" name="category" required class="w-full text-input border-2 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl px-4 py-4 text-lg">
                            <option value="">Select category...</option>
                            <option value="utilities" {{ old('category', $expense->category) == 'utilities' ? 'selected' : '' }}>Utilities</option>
                            <option value="supplies" {{ old('category', $expense->category) == 'supplies' ? 'selected' : '' }}>Supplies</option>
                            <option value="events" {{ old('category', $expense->category) == 'events' ? 'selected' : '' }}>Events</option>
                            <option value="maintenance" {{ old('category', $expense->category) == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                            <option value="subscriptions" {{ old('category', $expense->category) == 'subscriptions' ? 'selected' : '' }}>Subscriptions</option>
                            <option value="other" {{ old('category', $expense->category) == 'other' ? 'selected' : '' }}>Other</option>
                        </select>
                        <x-input-error :messages="$errors->get('category')" class="mt-2" />
                    </div>

                    <!-- Amount -->
                    <div class="mb-6">
                        <label for="amount" class="block text-sm font-semibold text-gray-700 mb-3">Amount <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-500 text-lg font-semibold">₱</span>
                            <input type="number" step="0.01" min="0.01" id="amount" name="amount" value="{{ old('amount', $expense->amount) }}" required
                                   class="w-full pl-12 pr-4 py-4 text-lg border-2 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl text-right font-semibold text-gray-900">
                        </div>
                        <x-input-error :messages="$errors->get('amount')" class="mt-2" />
                    </div>

                    <!-- Expense Date -->
                    <div class="mb-6">
                        <label for="expense_date" class="block text-sm font-semibold text-gray-700 mb-3">Date <span class="text-red-500">*</span></label>
                        <input type="date" id="expense_date" name="expense_date" value="{{ old('expense_date', $expense->expense_date) }}" required
                               class="w-full px-4 py-4 text-lg border-2 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl">
                        <x-input-error :messages="$errors->get('expense_date')" class="mt-2" />
                    </div>

                    <!-- Description -->
                    <div class="mb-8">
                        <label for="description" class="block text-sm font-semibold text-gray-700 mb-3">Description</label>
                        <textarea id="description" name="description" rows="4"
                                  class="w-full px-4 py-4 text-lg border-2 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl resize-vertical"
                                  placeholder="Details about this expense...">{{ old('description', $expense->description) }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>

                    <!-- Buttons -->
                    <div class="flex gap-4 pt-4">
                        <x-primary-button class="flex-1 bg-gradient-to-r from-indigo-500 to-indigo-600 hover:from-indigo-600 hover:to-indigo-700 text-lg py-4 px-8 rounded-xl font-semibold shadow-lg hover:shadow-xl transition-all">
                            Update Expense
                        </x-primary-button>
                        <a href="{{ route('expenses.index') }}"
                           class="flex-1 text-center bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-4 px-8 rounded-xl text-lg transition-all border border-gray-200">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
</xai:artifact>
