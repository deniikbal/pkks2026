@extends('home')

@section('title', $document->title . ' - ' . config('app.name'))

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/pdfjs-dist@4.0.379/web/pdf_viewer.css">
<style>
    .flipbook-container {
        width: 100%;
        height: calc(100vh - 250px);
        min-height: 600px;
        background: #525659;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    #flipbook {
        width: 100%;
        height: 100%;
        position: relative;
        display: flex;
        align-items: center;
        justify-center;
    }

    .flipbook-page {
        background: white;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }

    .loading-spinner {
        display: inline-block;
        width: 50px;
        height: 50px;
        border: 5px solid rgba(255, 255, 255, 0.3);
        border-radius: 50%;
        border-top-color: white;
        animation: spin 1s ease-in-out infinite;
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }

    .controls {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 0.5rem;
        padding: 1rem;
        margin: 1rem 0;
        display: flex;
        gap: 0.5rem;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
    }

    .control-btn {
        padding: 0.5rem 1rem;
        background: #3b82f6;
        color: white;
        border: none;
        border-radius: 0.375rem;
        cursor: pointer;
        font-size: 0.875rem;
        font-weight: 500;
        transition: background-color 0.2s;
    }

    .control-btn:hover {
        background: #2563eb;
    }

    .control-btn:disabled {
        background: #9ca3af;
        cursor: not-allowed;
    }

    .page-info {
        padding: 0.5rem 1rem;
        background: #f3f4f6;
        border-radius: 0.375rem;
        font-size: 0.875rem;
        font-weight: 500;
    }
</style>
@endpush

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- Breadcrumb --}}
    <nav class="flex mb-6" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li class="inline-flex items-center">
                <a href="{{ route('home') }}" class="text-gray-600 hover:text-gray-900 inline-flex items-center text-sm">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
                    </svg>
                    Home
                </a>
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    <a href="{{ route('categories.show', $document->category->slug) }}" class="ml-1 text-gray-600 hover:text-gray-900 text-sm md:ml-2">
                        {{ $document->category->name }}
                    </a>
                </div>
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    <span class="ml-1 text-gray-700 font-medium text-sm md:ml-2">{{ $document->title }}</span>
                </div>
            </li>
        </ol>
    </nav>

    {{-- Document Header --}}
    <div class="mb-6">
        <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-2">{{ $document->title }}</h1>
        @if($document->description)
            <p class="text-gray-600">{{ $document->description }}</p>
        @endif
    </div>

    {{-- Controls --}}
    <div class="controls">
        <button id="prevPage" class="control-btn">
            <svg class="w-5 h-5 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Previous
        </button>
        
        <span class="page-info">
            Page <span id="currentPage">1</span> of <span id="totalPages">-</span>
        </span>
        
        <button id="nextPage" class="control-btn">
            Next
            <svg class="w-5 h-5 inline ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
        </button>

        <button id="zoomIn" class="control-btn">
            <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7"></path>
            </svg>
        </button>

        <button id="zoomOut" class="control-btn">
            <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM13 10H7"></path>
            </svg>
        </button>
        
        <button id="fullscreen" class="control-btn">
            <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"></path>
            </svg>
        </button>
    </div>

    {{-- Flipbook Container --}}
    <div class="flipbook-container rounded-lg overflow-hidden" id="flipbookContainer">
        <div id="loading" class="flex flex-col items-center">
            <div class="loading-spinner"></div>
            <p class="text-white mt-4">Loading PDF...</p>
        </div>
        <canvas id="pdfCanvas" style="display: none; max-width: 100%; max-height: 100%;"></canvas>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/pdfjs-dist@4.0.379/build/pdf.min.mjs" type="module"></script>
<script type="module">
    import * as pdfjsLib from 'https://unpkg.com/pdfjs-dist@4.0.379/build/pdf.min.mjs';
    
    pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://unpkg.com/pdfjs-dist@4.0.379/build/pdf.worker.min.mjs';

    const pdfUrl = '{{ $document->pdf_source }}';
    const canvas = document.getElementById('pdfCanvas');
    const ctx = canvas.getContext('2d');
    const loading = document.getElementById('loading');
    
    let pdfDoc = null;
    let currentPage = 1;
    let scale = 1.5;
    let rendering = false;

    const prevButton = document.getElementById('prevPage');
    const nextButton = document.getElementById('nextPage');
    const zoomInButton = document.getElementById('zoomIn');
    const zoomOutButton = document.getElementById('zoomOut');
    const fullscreenButton = document.getElementById('fullscreen');
    const currentPageSpan = document.getElementById('currentPage');
    const totalPagesSpan = document.getElementById('totalPages');
    const flipbookContainer = document.getElementById('flipbookContainer');

    async function renderPage(pageNum) {
        if (rendering) return;
        rendering = true;

        const page = await pdfDoc.getPage(pageNum);
        const viewport = page.getViewport({ scale: scale });
        
        canvas.height = viewport.height;
        canvas.width = viewport.width;

        const renderContext = {
            canvasContext: ctx,
            viewport: viewport
        };

        await page.render(renderContext).promise;
        rendering = false;
        updateControls();
    }

    function updateControls() {
        currentPageSpan.textContent = currentPage;
        prevButton.disabled = currentPage <= 1;
        nextButton.disabled = currentPage >= pdfDoc.numPages;
    }

    prevButton.addEventListener('click', () => {
        if (currentPage <= 1) return;
        currentPage--;
        renderPage(currentPage);
    });

    nextButton.addEventListener('click', () => {
        if (currentPage >= pdfDoc.numPages) return;
        currentPage++;
        renderPage(currentPage);
    });

    zoomInButton.addEventListener('click', () => {
        scale += 0.25;
        renderPage(currentPage);
    });

    zoomOutButton.addEventListener('click', () => {
        if (scale <= 0.5) return;
        scale -= 0.25;
        renderPage(currentPage);
    });

    fullscreenButton.addEventListener('click', () => {
        if (!document.fullscreenElement) {
            flipbookContainer.requestFullscreen().catch(err => {
                console.error('Error attempting to enable fullscreen:', err);
            });
        } else {
            document.exitFullscreen();
        }
    });

    // Keyboard navigation
    document.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowLeft' && currentPage > 1) {
            currentPage--;
            renderPage(currentPage);
        } else if (e.key === 'ArrowRight' && currentPage < pdfDoc.numPages) {
            currentPage++;
            renderPage(currentPage);
        }
    });

    // Load PDF
    const loadingTask = pdfjsLib.getDocument(pdfUrl);
    loadingTask.promise.then(pdf => {
        pdfDoc = pdf;
        totalPagesSpan.textContent = pdf.numPages;
        loading.style.display = 'none';
        canvas.style.display = 'block';
        renderPage(currentPage);
    }).catch(error => {
        loading.innerHTML = `
            <svg class="w-12 h-12 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <p class="text-white mt-4">Error loading PDF</p>
            <p class="text-gray-300 text-sm mt-2">${error.message}</p>
        `;
        console.error('Error loading PDF:', error);
    });
</script>
@endpush
