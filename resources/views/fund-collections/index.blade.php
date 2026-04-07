<xai:artifact identifier="fund-collections-index" type="text/html" title="Fund Collections Index View">
@extends('layouts.app')

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-3xl font-bold text-gray-900">Fund Collections</h2>
        <a href="{{ route('fund-collections.create') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium transition duration-200">
            New Collection
        </a>
    </div>

    <!-- Search and Filter -->
    <div class="bg-white shadow-sm rounded-xl p-6 mb-6">
        <form method="GET" action="{{ route('fund-collections.index') }}" class="flex gap-4 flex-wrap items-end">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Search Member</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Member name..." class="w-64 text-input">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Date Range</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="text-input">
                <span class="px-2">-</span>
                <input type="date" name="date_to" value="{{ request('date_to') }}" class="text-input">
            </div>
            <x-primary-button type="submit" class="flex-shrink-0">Filter</x-primary-button>
            @if(request()->hasAny(['search', 'date_from', 'date_to']))
                <a href="{{ route('fund-collections.index') }}" class="text-gray-500 hover:text-gray-700 font-medium">Clear</a>
            @endif
        </form>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-gradient-to-r from-emerald-500 to-emerald-600 text-white p-8 rounded-xl shadow-lg transform hover:scale-105 transition-all">
            <div class="text-3xl font-bold mb-2">₱{{ number_format($totalCollections ?? 0, 2) }}</div>
            <div class="text-lg opacity-90">Total Collected</div>
        </div>
        <div class="bg-gradient-to-r from-purple-500 to-purple-600 text-white p-8 rounded-xl shadow-lg transform hover:scale-105 transition-all">
            <div class="text-3xl font-bold mb-2">{{ $collections->count() }}</div>
            <div class="text-lg opacity-90">Transactions</div>
        </div>
    </div>

    <!-- Collections Table -->
    <div class="bg-white shadow-xl rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider w-12">
                            <input type="checkbox" class="rounded border-gray-300">
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Member</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Amount</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Type</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Receipt</th>
                        <th class="px-6 py-4 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($collections as $collection)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <input type="checkbox" class="rounded border-gray-300">
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                {{ optional($collection->collected_at)->format('M d, Y') ?? 'N/A' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">
                                    {{ $collection->member->name ?? 'N/A' }}
                                </div>
                                <div class="text-xs text-gray-500">
                                    {{ $collection->member->id ?? '' }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-emerald-600">
                                ₱{{ number_format($collection->amount, 2) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                    {{ $collection->type == 'dues' ? 'bg-purple-100 text-purple-800' : 'bg-indigo-100 text-indigo-800' }}">
                                    {{ ucfirst($collection->type ?? 'Payment') }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                @if($collection->receipt_number)
                                    #{{ $collection->receipt_number }}
                                @else
                                    <span class="text-xs text-gray-400">No receipt</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                <a href="{{ route('members.show', $collection->member) }}" class="text-indigo-600 hover:text-indigo-900">View Member</a>
                                <a href="{{ route('fund-collections.edit', $collection) }}" class="text-blue-600 hover:text-blue-900">Edit</a>
                                <button onclick="confirmDelete({{ $collection->id }})" class="text-red-600 hover:text-red-900">Delete</button>
                                <form id="delete-form-{{ $collection->id }}" action="{{ route('fund-collections.destroy', $collection) }}" method="POST" class="hidden">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                                <div class="text-lg mb-2">No collections recorded</div>
                                <a href="{{ route('fund-collections.create') }}" class="text-emerald-600 hover:text-emerald-900 font-semibold text-lg">Record first collection</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($collections->hasPages())
            <div class="bg-gray-50 px-6 py-4">
                {{ $collections->appends(request()->query())->links() }}
            </div>
        @endif
    </div>
</div>

<script>
function confirmDelete(id) {
    if (confirm('Delete this collection record?')) {
        const form = document.getElementById('delete-form-' + id);
        if (form) { form.submit(); }
    }
}
</script>
@endsection
</xai:artifact>
