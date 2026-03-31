<xai:artifact identifier="budgets-create" type="text/html" title="Budgets Create View">
@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-200 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-2xl mx-auto">
        <div class="bg-white shadow-2xl rounded-3xl overflow-hidden">
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-8 py-8">
                <div class="flex items-center">
                    <svg class="w-12 h-12 text-white mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                    <div>
                        <h1 class="text-3xl font-bold text-white">New Budget</h1>
                        <p class="text-blue-100">Plan your club's finances</p>
                    </div>
                </div>
            </div>

            <div class="p-8">
                <form method="POST" action="{{ route('budgets.store') }}">
                    @csrf

                    <!-- Category -->
                    <div class="mb-6">
                        <label for="category" class="block text-sm font-semibold text-gray-700 mb-3">Category <span class="text-red-500">*</span></label>
                        <select id="category" name="category" required class="w-full text-input border-2 focus:border-blue-500 focus:ring-blue-500 rounded-xl px-4 py-4 text-lg" autofocus>
                            <option value="">Select category...</option>
                            <option value="events" {{ old('category') == 'events' ? 'selected' : '' }}>Events & Activities</option>
                            <option value="utilities" {{ old('category') == 'utilities' ? 'selected' : '' }}>Utilities</option>
                            <option value="supplies" {{ old('category') == 'supplies' ? 'selected' : '' }}>Supplies & Equipment</option>
                            <option value="subscriptions" {{ old('category') == 'subscriptions' ? 'selected' : '' }}>Subscriptions</option>
                            <option value="maintenance" {{ old('category') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                            <option value="other" {{ old('category') == 'other' ? 'selected' : '' }}>Other</option>
                        </select>
                        <x-input-error :messages="$errors->get('category')" class="mt-2" />
                    </div>

                    <!-- Allocated Amount -->
                    <div class="mb-6">
                        <label for="allocated_amount" class="block text-sm font-semibold text-gray-700 mb-3">Allocated Amount <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-500 text-lg font-semibold">₱</span>
                            <input type="number" step="0.01" min="0.01" id="allocated_amount" name="allocated_amount" value="{{ old('allocated_amount') }}" required
                                   class="w-full pl-12 pr-4 py-4 text-lg border-2 focus:border-blue-500 focus:ring-blue-500 rounded-xl text-right font-semibold text-gray-900"
                                   placeholder="0.00">
                        </div>
                        <x-input-error :messages="$errors->get('allocated_amount')" class="mt-2" />
                    </div>

                    <!-- Period -->
                    <div class="mb-6">
                        <label for="period" class="block text-sm font-semibold text-gray-700 mb-3">Budget Period</label>
                        <select id="period" name="period" class="w-full px-4 py-4 text-lg border-2 focus:border-blue-500 focus:ring-blue-500 rounded-xl">
                            <option value="monthly" {{ old('period') == 'monthly' ? 'selected' : '' }}>Monthly</option>
                            <option value="quarterly" {{ old('period') == 'quarterly' ? 'selected' : '' }}>Quarterly</option>
                            <option value="annual" {{ old('period', 'annual') == 'annual' ? 'selected' : '' }}>Annual</option>
                        </select>
                        <x-input-error :messages="$errors->get('period')" class="mt-2" />
                    </div>

                    <!-- Academic Year -->
                    <div class="mb-6">
                        <label for="academic_year" class="block text-sm font-semibold text-gray-700 mb-3">Academic Year <span class="text-red-500">*</span></label>
                        <input type="text" id="academic_year" name="academic_year" value="{{ old('academic_year', date('Y').'-'.(date('Y')+1)) }}" required
                               class="w-full px-4 py-4 text-lg border-2 focus:border-blue-500 focus:ring-blue-500 rounded-xl"
                               placeholder="2024-2025">
                        <x-input-error :messages="$errors->get('academic_year')" class="mt-2" />
                        <p class="text-xs text-gray-500 mt-1">Format: YYYY-YYYY</p>
                    </div>

                    <!-- Semester -->
                    <div class="mb-6">
                        <label for="semester" class="block text-sm font-semibold text-gray-700 mb-3">Semester <span class="text-red-500">*</span></label>
                        <select id="semester" name="semester" required class="w-full px-4 py-4 text-lg border-2 focus:border-blue-500 focus:ring-blue-500 rounded-xl">
                            <option value="1" {{ old('semester') == '1' ? 'selected' : '' }}>1st Semester</option>
                            <option value="2" {{ old('semester') == '2' ? 'selected' : '' }}>2nd Semester</option>
                        </select>
                        <x-input-error :messages="$errors->get('semester')" class="mt-2" />
                    </div>

                    <!-- Description -->
                    <div class="mb-8">
                        <label for="description" class="block text-sm font-semibold text-gray-700 mb-3">Description</label>
                        <textarea id="description" name="description" rows="3"
                                  class="w-full px-4 py-4 text-lg border-2 focus:border-blue-500 focus:ring-blue-500 rounded-xl resize-vertical"
                                  placeholder="Budget notes...">{{ old('description') }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>

                    <!-- Buttons -->
                    <div class="flex gap-4 pt-4">
                        <x-primary-button class="flex-1 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-lg py-4 px-8 rounded-xl font-semibold shadow-lg hover:shadow-xl transition-all">
                            Save Budget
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
