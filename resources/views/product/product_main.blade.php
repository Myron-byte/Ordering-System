@extends('layouts.app')

@section('title', 'Products')
@section('page-title', 'Products')

@section('content')
    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
        @forelse($productLines as $line)
            <a href="{{ route('vehicles.category', $line->productLine) }}" class="bg-white rounded-xl shadow p-6 hover:shadow-lg transition transform hover:scale-105">
                <div class="w-14 h-14 rounded-full flex items-center justify-center mb-4 text-2xl" style="background-color: {{ $line->categoryColor }}20;">
                    {{ $line->categoryIcon }}
                </div>
                <h3 class="text-lg font-semibold text-gray-800">{{ $line->productLine }}</h3>
                <p class="text-sm text-gray-600 mt-2 line-clamp-3">{{ $line->textDescription }}</p>
                <div class="mt-4 text-xs text-gray-500">
                    <span class="inline-block bg-gray-100 px-2 py-1 rounded">
                        {{ $line->products->count() }} items
                    </span>
                </div>
            </a>
        @empty
            <div class="col-span-full text-center py-12">
                <p class="text-gray-500">No product categories available.</p>
            </div>
        @endforelse
    </div>
@endsection
