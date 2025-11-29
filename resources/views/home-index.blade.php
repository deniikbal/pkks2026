@extends('home')

@section('title', 'Home - ' . config('app.name'))

@section('content')
<!-- Hero Section -->
<div class="relative bg-gradient-to-br from-purple-500 via-pink-500 to-red-500 text-white overflow-hidden">
    <div class="absolute inset-0 opacity-20">
        <div class="absolute top-0 right-0 w-96 h-96 bg-yellow-300 rounded-full -mr-48 -mt-48 blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-cyan-300 rounded-full -ml-48 -mb-48 blur-3xl"></div>
        <div class="absolute top-1/2 left-1/2 w-96 h-96 bg-green-300 rounded-full -translate-x-1/2 -translate-y-1/2 blur-3xl"></div>
    </div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="text-center">
            <!-- Logos Section -->
            <div class="flex justify-center gap-8 mb-8">
                <!-- Logo 1 -->
                <div class="flex justify-center">
                    <svg class="w-20 h-20 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                    </svg>
                </div>
                <!-- Logo 2 -->
                <div class="flex justify-center">
                    <svg class="w-20 h-20 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm3.5-9c.83 0 1.5-.67 1.5-1.5S16.33 8 15.5 8 14 8.67 14 9.5s.67 1.5 1.5 1.5zm-7 0c.83 0 1.5-.67 1.5-1.5S9.33 8 8.5 8 7 8.67 7 9.5 7.67 11 8.5 11zm3.5 6.5c2.33 0 4.31-1.46 5.11-3.5H6.89c.8 2.04 2.78 3.5 5.11 3.5z"/>
                    </svg>
                </div>
            </div>
            
            <!-- Title Section -->
            <h1 class="text-4xl sm:text-5xl font-bold mb-3 leading-tight">
                PENILAIAN KINERJA KEPALA SEKOLAH
            </h1>
            
            <!-- School Name -->
            <p class="text-2xl sm:text-3xl font-semibold text-blue-100 mb-2">
                SMAN 1 BANTARUJEG
            </p>
            
            <!-- Year -->
            <p class="text-xl sm:text-2xl text-blue-100 mb-8">
                Tahun 2025
            </p>
            
            <!-- Description -->
            <p class="text-lg sm:text-xl text-blue-100 max-w-2xl mx-auto mb-8">
                Sistem penilaian kinerja kepala sekolah yang komprehensif dan transparan
            </p>
            
            <div class="flex justify-center gap-4">
                <a href="#categories" class="px-8 py-3 bg-white text-blue-600 font-semibold rounded-sm hover:bg-blue-50 transition-colors shadow-lg">
                    Mulai Browsing
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Main Content Section -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    @if($categories->isEmpty())
        <div class="text-center py-20">
            <svg class="mx-auto h-20 w-20 text-gray-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            <h3 class="mt-4 text-2xl font-bold text-gray-900">Tidak ada kategori</h3>
            <p class="mt-2 text-gray-600">Mulai dengan membuat kategori di panel admin.</p>
        </div>
    @else
        <div id="categories" class="mb-6">
            <h2 class="text-3xl font-bold text-gray-900 mb-2">Kategori</h2>
            <p class="text-gray-600">Jelajahi koleksi dokumen kami</p>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($categories as $key => $category)
                @php
                    $colors = [
                        'from-pink-400 to-rose-400',
                        'from-blue-400 to-cyan-400',
                        'from-yellow-300 to-amber-400',
                        'from-green-400 to-emerald-400',
                        'from-purple-400 to-pink-400',
                        'from-indigo-400 to-blue-400',
                        'from-orange-300 to-yellow-300',
                        'from-teal-400 to-cyan-400',
                        'from-red-300 to-pink-300',
                    ];
                    $colorIndex = $key % count($colors);
                    $bgColor = $colors[$colorIndex];
                @endphp
                <a href="{{ route('categories.show', $category->slug) }}" 
                   class="group relative bg-white rounded-sm shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden hover:scale-105 border border-gray-100">
                    <!-- Card Header with Icon -->
                    <div class="relative h-32 bg-gradient-to-br {{ $bgColor }} flex items-center justify-center overflow-hidden">
                        <div class="absolute inset-0 opacity-10 group-hover:opacity-20 transition-opacity">
                            <svg class="w-full h-full" fill="currentColor" viewBox="0 0 100 100">
                                <circle cx="50" cy="50" r="40" opacity="0.1"/>
                                <circle cx="50" cy="50" r="30" opacity="0.1"/>
                            </svg>
                        </div>
                        <svg class="w-16 h-16 text-white relative z-10 group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                        </svg>
                    </div>
                    
                    <!-- Card Content -->
                    <div class="p-6">
                        <div class="flex items-start justify-between mb-3">
                            <h3 class="text-xl font-bold text-gray-900 group-hover:text-gray-700 transition-colors">
                                {{ $category->name }}
                            </h3>
                            @if($category->active_documents_count > 0)
                                <span class="inline-flex items-center px-3 py-1 rounded-sm text-xs font-bold bg-gray-200 text-gray-700">
                                    {{ $category->active_documents_count }}
                                </span>
                            @endif
                        </div>
                        
                        @if($category->description)
                            <p class="text-gray-600 line-clamp-2 mb-4 text-sm">
                                {{ $category->description }}
                            </p>
                        @endif

                        <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                            <span class="text-xs text-gray-500 font-medium">
                                {{ Str::plural('Document', $category->active_documents_count) }}
                            </span>
                            <div class="flex items-center text-sm font-semibold text-gray-700 group-hover:text-gray-900">
                                Explore
                                <svg class="ml-2 w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    @endif
</div>
@endsection
