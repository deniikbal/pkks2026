@extends('home')

@section('title', 'Home - ' . config('app.name'))

@section('content')
<!-- Hero Section with Vibrant Cyan Gradient -->
<div class="relative overflow-hidden" style="background: linear-gradient(135deg, #06b6d4 0%, #0891b2 50%, #0e7490 100%); min-height: 500px;">
    <!-- Animated Background Shapes -->
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-white/10 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-cyan-300/20 rounded-full blur-3xl"></div>
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-teal-300/10 rounded-full blur-3xl"></div>
    </div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="text-center">
            <!-- Logos Section -->
            <div class="flex justify-center gap-8 mb-8 animate-fade-in">
                <div class="w-20 h-20 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center shadow-xl border border-white/30">
                    <svg class="w-12 h-12 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                    </svg>
                </div>
                <div class="w-20 h-20 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center shadow-xl border border-white/30">
                    <svg class="w-12 h-12 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm3.5-9c.83 0 1.5-.67 1.5-1.5S16.33 8 15.5 8 14 8.67 14 9.5s.67 1.5 1.5 1.5zm-7 0c.83 0 1.5-.67 1.5-1.5S9.33 8 8.5 8 7 8.67 7 9.5 7.67 11 8.5 11zm3.5 6.5c2.33 0 4.31-1.46 5.11-3.5H6.89c.8 2.04 2.78 3.5 5.11 3.5z"/>
                    </svg>
                </div>
            </div>

            <!-- Title Section -->
            <h1 class="text-5xl sm:text-6xl font-extrabold mb-4 leading-tight text-white drop-shadow-lg">
                PENILAIAN KINERJA<br>KEPALA SEKOLAH
            </h1>

            <!-- School Name with Glassmorphism -->
            <div class="inline-block px-8 py-3 bg-white/20 backdrop-blur-md rounded-2xl border border-white/30 shadow-2xl mb-3">
                <p class="text-2xl sm:text-3xl font-bold text-white">
                    SMAN 1 BANTARUJEG
                </p>
            </div>

            <!-- Year Badge -->
            <div class="flex justify-center mb-8">
                <span class="inline-flex items-center gap-2 px-6 py-2 bg-white/10 backdrop-blur-sm text-white text-lg font-semibold rounded-full border border-white/20">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    Tahun 2025
                </span>
            </div>

            <!-- Description -->
            <p class="text-lg sm:text-xl text-white/90 max-w-2xl mx-auto mb-10 font-medium">
                Sistem penilaian kinerja kepala sekolah yang komprehensif dan transparan
            </p>

            <!-- CTA Button -->
            <div class="flex justify-center">
                <a href="#categories" class="group relative inline-flex items-center gap-3 px-10 py-4 bg-white text-cyan-600 font-bold text-lg rounded-xl hover:bg-cyan-50 transition-all duration-300 shadow-2xl hover:shadow-cyan-500/50 hover:scale-105">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                    Jelajahi Dokumen
                    <svg class="w-5 h-5 group-hover:translate-x-2 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                    </svg>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Main Content Section -->
<div class="bg-gray-50 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($categories->isEmpty())
            <!-- Empty State -->
            <div class="text-center py-20 bg-white rounded-2xl shadow-lg border-2 border-dashed border-gray-300">
                <div class="mb-6">
                    <svg class="mx-auto h-24 w-24 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <h3 class="text-3xl font-bold text-gray-900 mb-3">Tidak ada kategori</h3>
                <p class="text-gray-600 text-lg mb-8">Mulai dengan membuat kategori di panel admin</p>
                <a href="{{ url('/admin') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-cyan-500 to-teal-500 text-white font-semibold rounded-lg hover:from-cyan-600 hover:to-teal-600 transition-all shadow-lg">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    Ke Panel Admin
                </a>
            </div>
        @else
            <!-- Categories Header -->
            <div id="categories" class="text-center mb-12">
                <h2 class="text-4xl font-extrabold text-gray-900 mb-3">Kategori Dokumen</h2>
                <p class="text-gray-600 text-lg">Jelajahi koleksi dokumen kami berdasarkan kategori</p>
            </div>

            <!-- Categories Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach($categories as $key => $category)
                    @php
                        $colors = [
                            ['from' => 'from-cyan-400', 'to' => 'to-cyan-600', 'badge' => 'bg-cyan-500'],
                            ['from' => 'from-teal-400', 'to' => 'to-teal-600', 'badge' => 'bg-teal-500'],
                            ['from' => 'from-blue-400', 'to' => 'to-blue-600', 'badge' => 'bg-blue-500'],
                            ['from' => 'from-emerald-400', 'to' => 'to-emerald-600', 'badge' => 'bg-emerald-500'],
                            ['from' => 'from-sky-400', 'to' => 'to-sky-600', 'badge' => 'bg-sky-500'],
                            ['from' => 'from-indigo-400', 'to' => 'to-indigo-600', 'badge' => 'bg-indigo-500'],
                        ];
                        $colorIndex = $key % count($colors);
                        $color = $colors[$colorIndex];
                    @endphp
                    
                    <a href="{{ route('categories.show', $category->slug) }}" 
                       class="group relative bg-white rounded-xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden border border-gray-200 hover:border-cyan-400 hover:-translate-y-2">
                        
                        <!-- Card Header with Gradient -->
                        <div class="relative h-36 bg-gradient-to-br {{ $color['from'] }} {{ $color['to'] }} flex items-center justify-center">
                            <!-- Icon Background -->
                            <div class="absolute inset-0 opacity-20">
                                <svg class="w-full h-full text-white" fill="currentColor" viewBox="0 0 100 100">
                                    <circle cx="50" cy="50" r="40" opacity="0.2"/>
                                    <circle cx="50" cy="50" r="25" opacity="0.3"/>
                                </svg>
                            </div>
                            
                            <!-- Document Icon -->
                            <svg class="w-16 h-16 text-white relative z-10 group-hover:scale-110 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            
                            <!-- Document Count Badge -->
                            @if($category->active_documents_count > 0)
                                <div class="absolute top-3 right-3">
                                    <span class="inline-flex items-center justify-center w-10 h-10 {{ $color['badge'] }} text-white text-sm font-bold rounded-full shadow-lg">
                                        {{ $category->active_documents_count }}
                                    </span>
                                </div>
                            @endif
                        </div>

                        <!-- Card Content -->
                        <div class="p-5">
                            <h3 class="text-lg font-bold text-gray-900 mb-2 group-hover:text-cyan-600 transition-colors line-clamp-2">
                                {{ $category->name }}
                            </h3>

                            @if($category->description)
                                <p class="text-gray-600 text-sm line-clamp-2 mb-4">
                                    {{ $category->description }}
                                </p>
                            @endif

                            <!-- Footer -->
                            <div class="flex items-center justify-between pt-3 border-t border-gray-100">
                                <span class="text-xs text-gray-500 font-medium uppercase tracking-wide">
                                    {{ $category->active_documents_count }} {{ Str::plural('Dokumen', $category->active_documents_count) }}
                                </span>
                                <div class="flex items-center text-cyan-600 group-hover:text-cyan-700">
                                    <span class="text-sm font-semibold mr-1">Lihat</span>
                                    <svg class="w-4 h-4 group-hover:translate-x-2 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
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
</div>
@endsection
