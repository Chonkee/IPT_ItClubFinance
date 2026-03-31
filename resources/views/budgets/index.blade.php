<xai:artifact identifier="budgets-index" type="text/html" title="Budgets Index View">
@extends('layouts.app')

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-3xl font-bold text-gray-900">Budgets</h2>
        <a href="{{ route('budgets.create') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium transition duration-200">
            Add New Budget
        </a>
    </div>

    <!-- Search and Filter -->
    <div class="bg-white shadow-sm rounded-xl p-6 mb-6">
        <form method="GET" action="{{ route('budgets.index') }}" class="flex gap-4 flex-wrap items-end">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Category..." class="w-64 text-input">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                <select name="category" class="text-input">
                    <option value="">All Categories</option>
                    <option value="events" {{ request('category') == 'events' ? 'selected' : '' }}>Events</option>
                    <option value="utilities" {{ request('category') == 'utilities' ? 'selected' : '' }}>Utilities</option>
                    <option value="supplies" {{ request('category') == 'supplies' ? 'selected' : '' }}>Supplies</option>
                </select>
            </div>
            <x-primary-button type="submit" class="flex-shrink-0">Filter</x-primary-button>
            @if(request()->hasAny(['search', 'category']))
                <a href="{{ route('budgets.index') }}" class="text-gray-500 hover:text-gray-700 font-medium">Clear</a>
            @endif
        </form>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white p-8 rounded-xl shadow-lg transform hover:scale-105 transition-all">
            <div class="text-3xl font-bold mb-2">₱{{ number_format($totalBudget ?? 0, 2) }}</div>
            <div class="text-lg opacity-90">Total Budget</div>
        </div>
        <div class="bg-gradient-to-r from-emerald-500 to-emerald-600 text-white p-8 rounded-xl shadow-lg transform hover:scale-105 transition-all">
            <div class="text-3xl font-bold mb-2">₱{{ number_format($remainingBudget ?? 0, 2) }}</div>
            <div class="text-lg opacity-90">Remaining</div>
        </div>
        <div class="bg-gradient-to-r from-orange-500 to-orange-600 text-white p-8 rounded-xl shadow-lg transform hover:scale-105 transition-all">
            <div class="text-3xl font-bold mb-2">{{ number_format(($usedBudget ?? 0), 0) }}%</div>
            <div class="text-lg opacity-90">Utilized</div>
        </div>
    </div>

    <!-- Budgets Table -->
    <div class="bg-white shadow-xl rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider w-12">
                            <input type="checkbox" class="rounded border-gray-300">
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Category</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Allocated</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Spent</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Remaining</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Period</th>
                        <th class="px-6 py-4 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($budgets as $budget)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <input type="checkbox" class="rounded border-gray-300">
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full bg-blue-100 text-blue-800">
                                    {{ ucfirst($budget->category) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
                                ₱{{ number_format($budget->allocated_amount, 2) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                ₱{{ number_format($budget->spent_amount ?? 0, 2) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    {{ ($budget->remaining_amount ?? 0) > 0 ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                                    ₱{{ number_format($budget->remaining_amount ?? 0, 2) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                {{ $budget->period ?? 'Annual' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                <a href="{{ route('budgets.edit', $budget) }}" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                                <button onclick="confirmDelete({{ $budget->id }})" class="text-red-600 hover:text-red-900">Delete</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                                <div class="text-lg mb-2">No budgets set up yet</div>
                                <a href="{{ route('budgets.create') }}" class="text-indigo-600 hover:text-indigo-900 font-semibold text-lg">Create your first budget</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($budgets->hasPages())
            <div class="bg-gray-50 px-6 py-4">
                {{ $budgets->appends(request()->query())->links() }}
            </div>
        @endif
    </div>
</div>

<script>
function confirmDelete(id) {
    if (confirm('Are you sure you want to delete this budget?')) {
        // Handle delete
    }
}
</script>
@endsection
</xai:artifact>
