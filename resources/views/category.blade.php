@extends('home')

@section('title', $category->name . ' - ' . config('app.name'))

@section('content')
<!-- Hero Section -->
<div class="relative bg-gradient-to-br from-blue-600 via-blue-700 to-indigo-900 text-white">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 right-0 w-96 h-96 bg-white rounded-full -mr-48 -mt-48"></div>
    </div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <!-- Breadcrumb -->
        <nav class="flex mb-6" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="{{ route('home') }}" class="text-blue-100 hover:text-white inline-flex items-center transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
                        </svg>
                        Beranda
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-6 h-6 text-blue-300" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="ml-1 text-white font-medium md:ml-2">{{ $category->name }}</span>
                    </div>
                </li>
            </ol>
        </nav>

        <h1 class="text-4xl sm:text-5xl font-bold mb-3">{{ $category->name }}</h1>
        @if($category->description)
            <p class="text-blue-100 text-lg max-w-2xl">{{ $category->description }}</p>
        @endif
    </div>
</div>

<!-- Search Section -->
<div class="bg-gray-50 border-b border-gray-200 sticky top-0 z-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
        <form method="GET" action="{{ route('categories.show', $category->slug) }}" class="max-w-2xl">
            <div class="relative">
                <svg class="absolute inset-y-0 left-3 h-5 w-5 text-gray-400 my-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                <input type="search" 
                       name="search" 
                       id="search" 
                       value="{{ request('search') }}"
                       class="block w-full pl-10 pr-4 py-3 border border-gray-300 rounded-sm bg-white text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                       placeholder="Cari dokumen...">
            </div>
        </form>
    </div>
</div>

<!-- Main Content -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    @if($documents->isEmpty())
        <div class="text-center py-20">
            <svg class="mx-auto h-20 w-20 text-gray-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            <h3 class="mt-4 text-2xl font-bold text-gray-900">Dokumen tidak ditemukan</h3>
            <p class="mt-2 text-gray-600">
                @if(request('search'))
                    Coba sesuaikan pencarian Anda untuk menemukan apa yang dicari.
                @else
                    Kategori ini belum memiliki dokumen.
                @endif
            </p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-10">
            @foreach($documents as $key => $document)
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
                <a href="{{ route('documents.show', $document) }}" 
                   class="group relative bg-white rounded-sm shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden hover:scale-105 border border-gray-100">
                    <!-- Document Icon Background -->
                    <div class="h-32 bg-gradient-to-br {{ $bgColor }} flex items-center justify-center relative overflow-hidden">
                        <div class="absolute inset-0 opacity-10 group-hover:opacity-20 transition-opacity">
                            <svg class="w-full h-full" fill="currentColor" viewBox="0 0 100 100">
                                <circle cx="50" cy="50" r="40" opacity="0.1"/>
                            </svg>
                        </div>
                        <svg class="w-14 h-14 text-white relative z-10 group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                        </svg>
                    </div>
                    
                    <!-- Document Info -->
                    <div class="p-5">
                        <h3 class="text-lg font-bold text-gray-900 group-hover:text-gray-700 transition-colors line-clamp-2 mb-2">
                            {{ $document->title }}
                        </h3>
                        
                        @if($document->description)
                            <p class="text-sm text-gray-600 line-clamp-2 mb-4">
                                {{ $document->description }}
                            </p>
                        @endif

                        <div class="flex items-center gap-2 mb-4">
                            @if($document->hasFile())
                                <span class="inline-flex items-center px-2.5 py-1 rounded-sm text-xs font-semibold bg-green-100 text-green-700">
                                    <svg class="w-3.5 h-3.5 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3z"></path>
                                    </svg>
                                    Berkas
                                </span>
                            @endif
                            @if($document->hasLink())
                                <span class="inline-flex items-center px-2.5 py-1 rounded-sm text-xs font-semibold bg-blue-100 text-blue-700">
                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.658 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path>
                                    </svg>
                                    Tautan
                                </span>
                            @endif
                        </div>

                        <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                            <span class="text-xs text-gray-500 font-medium">Lihat Detail</span>
                            <svg class="w-4 h-4 text-gray-700 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        <!-- Pagination -->
        @if($documents->hasPages())
            <div class="mt-10 flex justify-center">
                {{ $documents->links() }}
            </div>
        @endif
    @endif
</div>
@endsection
