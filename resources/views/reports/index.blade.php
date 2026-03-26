@extends('layouts.app')

@section('title', 'Financial Reports')

@section('header', 'Financial Reports')

@section('content')
<div class="bg-white shadow rounded-lg p-6">
    <h2 class="text-2xl font-bold mb-6">Financial Summary</h2>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="text-center p-6 bg-gray-50 rounded-lg">
            <h3 class="text-3xl font-bold text-green-600">{{ number_format($collections, 2) }}</h3>
            <p>Total Collections</p>
        </div>
        <div class="text-center p-6 bg-gray-50 rounded-lg">
            <h3 class="text-3xl font-bold text-red-600">{{ number_format($expenses, 2) }}</h3>
            <p>Total Expenses</p>
        </div>
        <div class="text-center p-6 bg-gray-50 rounded-lg">
            <h3 class="text-3xl font-bold text-blue-600">{{ number_format($balance, 2) }}</h3>
            <p>Net Balance</p>
        </div>
    </div>

    <div class="flex justify-center">
        <a href="{{ route('reports.financial.pdf') }}" class="bg-green-500 text-white px-6 py-3 rounded-lg hover:bg-green-600 font-semibold">
            Download PDF Report
        </a>
    </div>
</div>
@endsection
