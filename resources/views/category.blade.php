@extends('home')

@section('title', $category->name . ' - ' . config('app.name'))

@section('content')
<style>
    .category-page {
        background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 50%, #bae6fd 100%);
        min-height: 100vh;
    }

    .breadcrumb-pills {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.875rem;
        flex-wrap: wrap;
        margin-bottom: 1.5rem;
    }

    .breadcrumb-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        padding: 0.375rem 0.75rem;
        background: white;
        border-radius: 0.25rem;
        border: 1px solid #e2e8f0;
        text-decoration: none;
        color: #0f172a;
        font-weight: 500;
        white-space: nowrap;
        transition: all 0.2s;
    }

    .breadcrumb-pill:hover {
        background: #06b6d4;
        color: white;
        border-color: #06b6d4;
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(6, 182, 212, 0.3);
    }

    .breadcrumb-pill.active {
        background: linear-gradient(135deg, #06b6d4, #0891b2);
        color: white;
        border-color: #06b6d4;
        font-weight: 600;
    }

    .breadcrumb-chevron {
        color: #06b6d4;
        font-weight: bold;
        font-size: 1rem;
    }

    .search-wrapper {
        background: white;
        border: 2px solid #06b6d4;
        border-radius: 0.5rem;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(6, 182, 212, 0.15);
        transition: all 0.3s;
    }

    .search-wrapper:focus-within {
        border-color: #0891b2;
        box-shadow: 0 6px 20px rgba(6, 182, 212, 0.25);
        transform: translateY(-2px);
    }

    .search-input {
        border: none;
        outline: none;
        width: 100%;
        padding: 1rem 1rem 1rem 3.5rem;
        font-size: 1rem;
        color: #0f172a;
        background: transparent;
    }

    .search-input::placeholder {
        color: #94a3b8;
    }

    .search-icon {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: #06b6d4;
    }

    .document-card {
        background: white;
        border-radius: 0.75rem;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        transition: all 0.3s;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .document-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 24px rgba(6, 182, 212, 0.2);
        border-color: #06b6d4;
    }

    .document-card-header {
        height: 160px;
        position: relative;
        overflow: hidden;
    }

    .document-card-icon {
        position: relative;
        z-index: 10;
        transition: transform 0.3s;
    }

    .document-card:hover .document-card-icon {
        transform: scale(1.15);
    }

    .badge-file {
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
        padding: 0.25rem 0.75rem;
        border-radius: 0.25rem;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
    }

    .badge-link {
        background: linear-gradient(135deg, #06b6d4, #0891b2);
        color: white;
        padding: 0.25rem 0.75rem;
        border-radius: 0.25rem;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
    }
</style>

<div class="category-page">
    <!-- Header Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-6">
        <!-- Category Header with Breadcrumb -->
        <div class="bg-white/80 backdrop-blur-md rounded-2xl p-8 border border-cyan-200 shadow-xl mb-8">
            <!-- Breadcrumb Pills -->
            <div class="breadcrumb-pills">
                <a href="{{ route('home') }}" class="breadcrumb-pill">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                    </svg>
                    Beranda
                </a>
                
                <span class="breadcrumb-chevron">›</span>
                
                <span class="breadcrumb-pill active">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                    {{ $category->name }}
                </span>
            </div>

            <!-- Category Title & Description -->
            <div class="flex items-start gap-4">
                <div class="w-16 h-16 bg-gradient-to-br from-cyan-500 to-teal-500 rounded-xl flex items-center justify-center flex-shrink-0 shadow-lg">
                    <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                    </svg>
                </div>
                <div class="flex-1">
                    <h1 class="text-4xl font-extrabold text-gray-900 mb-2">{{ $category->name }}</h1>
                    @if($category->description)
                        <p class="text-gray-600 text-lg">{{ $category->description }}</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Full Page Search -->
        <div class="mb-8">
            <form method="GET" action="{{ route('categories.show', $category->slug) }}">
                <div class="search-wrapper relative">
                    <svg class="search-icon w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input 
                        type="search" 
                        name="search" 
                        value="{{ request('search') }}"
                        class="search-input"
                        placeholder="Cari dokumen dalam kategori {{ $category->name }}...">
                </div>
                @if(request('search'))
                    <div class="mt-3 flex items-center gap-2">
                        <span class="text-sm text-gray-600">Pencarian untuk:</span>
                        <span class="inline-flex items-center gap-2 px-3 py-1 bg-cyan-100 text-cyan-700 rounded-full text-sm font-semibold">
                            "{{ request('search') }}"
                            <a href="{{ route('categories.show', $category->slug) }}" class="hover:text-cyan-900">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </a>
                        </span>
                    </div>
                @endif
            </form>
        </div>
    </div>

    <!-- Documents Grid -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
        @if($documents->isEmpty())
            <!-- Empty State -->
            <div class="text-center py-20 bg-white rounded-2xl shadow-lg border-2 border-dashed border-cyan-300">
                <div class="mb-6">
                    <svg class="mx-auto h-24 w-24 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <h3 class="text-3xl font-bold text-gray-900 mb-3">
                    @if(request('search'))
                        Dokumen tidak ditemukan
                    @else
                        Belum ada dokumen
                    @endif
                </h3>
                <p class="text-gray-600 text-lg mb-6">
                    @if(request('search'))
                        Coba sesuaikan kata kunci pencarian Anda atau <a href="{{ route('categories.show', $category->slug) }}" class="text-cyan-600 hover:text-cyan-700 font-semibold">hapus filter pencarian</a>
                    @else
                        Kategori <span class="font-semibold text-cyan-600">{{ $category->name }}</span> belum memiliki dokumen
                    @endif
                </p>
                @if(!request('search'))
                    <a href="{{ url('/admin') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-cyan-500 to-teal-500 text-white font-semibold rounded-lg hover:from-cyan-600 hover:to-teal-600 transition-all shadow-lg">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                        </svg>
                        Tambah Dokumen
                    </a>
                @endif
            </div>
        @else
            <!-- Documents Count -->
            <div class="mb-6 flex items-center justify-between">
                <p class="text-gray-700 font-medium">
                    Menampilkan <span class="font-bold text-cyan-600">{{ $documents->count() }}</span> dari <span class="font-bold text-cyan-600">{{ $documents->total() }}</span> dokumen
                </p>
                @if(request('search'))
                    <a href="{{ route('categories.show', $category->slug) }}" class="text-sm text-cyan-600 hover:text-cyan-700 font-semibold flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        Hapus Pencarian
                    </a>
                @endif
            </div>

            <!-- Documents Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-10">
                @foreach($documents as $key => $document)
                    @php
                        $colors = [
                            ['from' => 'from-cyan-400', 'to' => 'to-cyan-600'],
                            ['from' => 'from-teal-400', 'to' => 'to-teal-600'],
                            ['from' => 'from-blue-400', 'to' => 'to-blue-600'],
                            ['from' => 'from-emerald-400', 'to' => 'to-emerald-600'],
                            ['from' => 'from-sky-400', 'to' => 'to-sky-600'],
                            ['from' => 'from-indigo-400', 'to' => 'to-indigo-600'],
                        ];
                        $colorIndex = $key % count($colors);
                        $color = $colors[$colorIndex];
                    @endphp
                    
                    <a href="{{ route('documents.show', $document) }}" class="document-card group">
                        <!-- Card Header with Gradient -->
                        <div class="document-card-header bg-gradient-to-br {{ $color['from'] }} {{ $color['to'] }} flex items-center justify-center">
                            <!-- Background Pattern -->
                            <div class="absolute inset-0 opacity-20">
                                <svg class="w-full h-full text-white" fill="currentColor" viewBox="0 0 100 100">
                                    <circle cx="50" cy="50" r="40" opacity="0.2"/>
                                    <circle cx="50" cy="50" r="25" opacity="0.3"/>
                                    <circle cx="50" cy="50" r="10" opacity="0.4"/>
                                </svg>
                            </div>
                            
                            <!-- Document Icon -->
                            <svg class="document-card-icon w-20 h-20 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>

                        <!-- Card Content -->
                        <div class="p-5">
                            <h3 class="text-lg font-bold text-gray-900 group-hover:text-cyan-600 transition-colors line-clamp-2 mb-2">
                                {{ $document->title }}
                            </h3>
                            
                            @if($document->description)
                                <p class="text-sm text-gray-600 line-clamp-3 mb-4">
                                    {{ $document->description }}
                                </p>
                            @endif

                            <!-- Badges -->
                            <div class="flex items-center gap-2 mb-4 flex-wrap">
                                @if($document->hasFile())
                                    <span class="badge-file">
                                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"/>
                                        </svg>
                                        Berkas PDF
                                    </span>
                                @endif
                                @if($document->hasLink())
                                    <span class="badge-link">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.658 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                                        </svg>
                                        Link Eksternal
                                    </span>
                                @endif
                            </div>

                            <!-- Footer -->
                            <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                                <span class="text-xs text-gray-500 font-medium uppercase tracking-wide">
                                    Lihat Detail
                                </span>
                                <svg class="w-5 h-5 text-cyan-600 group-hover:translate-x-2 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            <!-- Pagination -->
            @if($documents->hasPages())
                <div class="mt-10 flex justify-center">
                    <div class="bg-white rounded-lg shadow-md px-4 py-3 border border-cyan-200">
                        {{ $documents->links() }}
                    </div>
                </div>
            @endif
        @endif
    </div>
</div>
@endsection
