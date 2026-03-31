<xai:artifact identifier="budgets-edit" type="text/html" title="Budgets Edit View">
@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-200 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-2xl mx-auto">
        <div class="bg-white shadow-2xl rounded-3xl overflow-hidden">
            <div class="bg-gradient-to-r from-emerald-500 to-emerald-600 px-8 py-8">
                <div class="flex items-center">
                    <svg class="w-12 h-12 text-white mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                    <div>
                        <h1 class="text-3xl font-bold text-white">Edit Budget</h1>
                        <p class="text-emerald-100">#{{ $budget->id }} - {{ ucfirst($budget->category) }}</p>
                    </div>
                </div>
            </div>

            <div class="p-8">
                <form method="POST" action="{{ route('budgets.update', $budget) }}">
                    @csrf @method('PUT')

                    <!-- Category -->
                    <div class="mb-6">
                        <label for="category" class="block text-sm font-semibold text-gray-700 mb-3">Category <span class="text-red-500">*</span></label>
                        <select id="category" name="category" required class="w-full text-input border-2 focus:border-emerald-500 focus:ring-emerald-500 rounded-xl px-4 py-4 text-lg">
                            <option value="">Select category...</option>
                            <option value="events" {{ old('category', $budget->category) == 'events' ? 'selected' : '' }}>Events & Activities</option>
                            <option value="utilities" {{ old('category', $budget->category) == 'utilities' ? 'selected' : '' }}>Utilities</option>
                            <option value="supplies" {{ old('category', $budget->category) == 'supplies' ? 'selected' : '' }}>Supplies & Equipment</option>
                            <option value="subscriptions" {{ old('category', $budget->category) == 'subscriptions' ? 'selected' : '' }}>Subscriptions</option>
                            <option value="maintenance" {{ old('category', $budget->category) == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                            <option value="other" {{ old('category', $budget->category) == 'other' ? 'selected' : '' }}>Other</option>
                        </select>
                        <x-input-error :messages="$errors->get('category')" class="mt-2" />
                    </div>

                    <!-- Allocated Amount -->
                    <div class="mb-6">
                        <label for="allocated_amount" class="block text-sm font-semibold text-gray-700 mb-3">Allocated Amount <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-500 text-lg font-semibold">₱</span>
                            <input type="number" step="0.01" min="0.01" id="allocated_amount" name="allocated_amount" value="{{ old('allocated_amount', $budget->allocated_amount) }}" required
                                   class="w-full pl-12 pr-4 py-4 text-lg border-2 focus:border-emerald-500 focus:ring-emerald-500 rounded-xl text-right font-semibold text-gray-900">
                        </div>
                        <x-input-error :messages="$errors->get('allocated_amount')" class="mt-2" />
                    </div>

                    <!-- Period -->
                    <div class="mb-6">
                        <label for="period" class="block text-sm font-semibold text-gray-700 mb-3">Budget Period</label>
                        <select id="period" name="period" class="w-full px-4 py-4 text-lg border-2 focus:border-emerald-500 focus:ring-emerald-500 rounded-xl">
                            <option value="monthly" {{ old('period', $budget->period) == 'monthly' ? 'selected' : '' }}>Monthly</option>
                            <option value="quarterly" {{ old('period', $budget->period) == 'quarterly' ? 'selected' : '' }}>Quarterly</option>
                            <option value="annual" {{ old('period', $budget->period) == 'annual' ? 'selected' : '' }}>Annual</option>
                        </select>
                        <x-input-error :messages="$errors->get('period')" class="mt-2" />
                    </div>

                    <!-- Description -->
                    <div class="mb-8">
                        <label for="description" class="block text-sm font-semibold text-gray-700 mb-3">Description</label>
                        <textarea id="description" name="description" rows="3"
                                  class="w-full px-4 py-4 text-lg border-2 focus:border-emerald-500 focus:ring-emerald-500 rounded-xl resize-vertical"
                                  placeholder="Budget notes...">{{ old('description', $budget->description) }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>

                    <!-- Buttons -->
                    <div class="flex gap-4 pt-4">
                        <x-primary-button class="flex-1 bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-600 hover:to-emerald-700 text-lg py-4 px-8 rounded-xl font-semibold shadow-lg hover:shadow-xl transition-all">
                            Update Budget
                        </x-primary-button>
                        <a href="{{ route('budgets.index') }}"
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
