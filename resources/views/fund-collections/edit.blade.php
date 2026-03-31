<xai:artifact identifier="fund-collections-edit" type="text/html" title="Fund Collections Edit View">
@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-200 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-2xl mx-auto">
        <div class="bg-white shadow-2xl rounded-3xl overflow-hidden">
            <div class="bg-gradient-to-r from-purple-500 to-purple-600 px-8 py-8">
                <div class="flex items-center">
                    <svg class="w-12 h-12 text-white mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                    <div>
                        <h1 class="text-3xl font-bold text-white">Edit Collection</h1>
                        <p class="text-purple-100">#{{ $collection->id }} - {{ $collection->member->name ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>

            <div class="p-8">
                <form method="POST" action="{{ route('fund-collections.update', $collection) }}">
                    @csrf @method('PUT')

                    <!-- Member -->
                    <div class="mb-6">
                        <label for="member_id" class="block text-sm font-semibold text-gray-700 mb-3">Member <span class="text-red-500">*</span></label>
                        <select id="member_id" name="member_id" required class="w-full text-input border-2 focus:border-purple-500 focus:ring-purple-500 rounded-xl px-4 py-4 text-lg">
                            <option value="">Select member...</option>
                            @foreach($members ?? [] as $member)
                                <option value="{{ $member->id }}" {{ old('member_id', $collection->member_id) == $member->id ? 'selected' : '' }}>
                                    {{ $member->name }} ({{ $member->member_id ?? 'ID-' . $member->id }})
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('member_id')" class="mt-2" />
                    </div>

                    <!-- Amount -->
                    <div class="mb-6">
                        <label for="amount" class="block text-sm font-semibold text-gray-700 mb-3">Amount <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-500 text-lg font-semibold">₱</span>
                            <input type="number" step="0.01" min="0.01" id="amount" name="amount" value="{{ old('amount', $collection->amount) }}" required
                                   class="w-full pl-12 pr-4 py-4 text-lg border-2 focus:border-purple-500 focus:ring-purple-500 rounded-xl text-right font-semibold text-gray-900">
                        </div>
                        <x-input-error :messages="$errors->get('amount')" class="mt-2" />
                    </div>

                    <!-- Collection Date -->
                    <div class="mb-6">
                        <label for="collection_date" class="block text-sm font-semibold text-gray-700 mb-3">Date <span class="text-red-500">*</span></label>
                        <input type="date" id="collection_date" name="collection_date" value="{{ old('collection_date', $collection->collection_date) }}" required
                               class="w-full px-4 py-4 text-lg border-2 focus:border-purple-500 focus:ring-purple-500 rounded-xl">
                        <x-input-error :messages="$errors->get('collection_date')" class="mt-2" />
                    </div>

                    <!-- Type -->
                    <div class="mb-6">
                        <label for="type" class="block text-sm font-semibold text-gray-700 mb-3">Payment Type</label>
                        <select id="type" name="type" class="w-full px-4 py-4 text-lg border-2 focus:border-purple-500 focus:ring-purple-500 rounded-xl">
                            <option value="dues" {{ old('type', $collection->type) == 'dues' ? 'selected' : '' }}>Membership Dues</option>
                            <option value="donation" {{ old('type', $collection->type) == 'donation' ? 'selected' : '' }}>Donation</option>
                            <option value="fee" {{ old('type', $collection->type) == 'fee' ? 'selected' : '' }}>Activity Fee</option>
                            <option value="other" {{ old('type', $collection->type) == 'other' ? 'selected' : '' }}>Other</option>
                        </select>
                        <x-input-error :messages="$errors->get('type')" class="mt-2" />
                    </div>

                    <!-- Receipt Number -->
                    <div class="mb-8">
                        <label for="receipt_number" class="block text-sm font-semibold text-gray-700 mb-3">Receipt Number</label>
                        <input type="text" id="receipt_number" name="receipt_number" value="{{ old('receipt_number', $collection->receipt_number) }}"
                               class="w-full px-4 py-4 text-lg border-2 focus:border-purple-500 focus:ring-purple-500 rounded-xl"
                               placeholder="REC-2024-001">
                        <x-input-error :messages="$errors->get('receipt_number')" class="mt-2" />
                    </div>

                    <!-- Buttons -->
                    <div class="flex gap-4 pt-4">
                        <x-primary-button class="flex-1 bg-gradient-to-r from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 text-lg py-4 px-8 rounded-xl font-semibold shadow-lg hover:shadow-xl transition-all">
                            Update Collection
                        </x-primary-button>
                        <a href="{{ route('fund-collections.index') }}"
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
