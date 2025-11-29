@extends('home')

@section('title', $document->title . ' - ' . config('app.name'))

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/pdfjs-dist@4.0.379/web/pdf_viewer.css">
<style>
    :root {
        --primary: #2563eb;
        --primary-dark: #1e40af;
        --primary-light: #3b82f6;
    }

    .pdf-viewer-wrapper {
        min-height: 100vh;
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    }

    .document-header {
        background: white;
        border-bottom: 1px solid #e5e7eb;
        padding: 1.5rem 0;
        margin-bottom: 2rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
    }

    .breadcrumb-container {
        max-width: 1280px;
        margin: 0 auto;
        padding: 0 1rem;
    }

    .breadcrumb-list {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.875rem;
        margin-bottom: 1rem;
    }

    .breadcrumb-item a {
        color: #3b82f6;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 0.25rem;
        transition: color 0.2s;
    }

    .breadcrumb-item a:hover {
        color: #1e40af;
        text-decoration: underline;
    }

    .breadcrumb-separator {
        color: #d1d5db;
        margin: 0 0.5rem;
    }

    .document-title {
        font-size: 2rem;
        font-weight: 700;
        color: #111827;
        margin-bottom: 0.5rem;
        line-height: 1.2;
    }

    .document-meta {
        display: flex;
        align-items: center;
        gap: 1rem;
        color: #6b7280;
        font-size: 0.875rem;
        flex-wrap: wrap;
    }

    .document-description {
        color: #4b5563;
        margin-top: 0.75rem;
        font-size: 0.95rem;
        line-height: 1.6;
    }

    .pdf-controls {
        background: white;
        border-radius: 0.75rem;
        padding: 1rem;
        display: flex;
        gap: 0.75rem;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        margin: 0 auto 1.5rem;
        max-width: 1000px;
    }

    .control-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.625rem 1rem;
        background: var(--primary-light);
        color: white;
        border: none;
        border-radius: 0.5rem;
        cursor: pointer;
        font-size: 0.875rem;
        font-weight: 500;
        transition: all 0.2s ease;
        white-space: nowrap;
    }

    .control-btn:hover:not(:disabled) {
        background: var(--primary-dark);
        transform: translateY(-1px);
        box-shadow: 0 4px 6px rgba(37, 99, 235, 0.2);
    }

    .control-btn:disabled {
        background: #d1d5db;
        cursor: not-allowed;
        opacity: 0.6;
    }

    .control-btn svg {
        width: 1rem;
        height: 1rem;
    }

    .page-separator {
        height: 1.5rem;
        width: 1px;
        background: #e5e7eb;
    }

    .page-indicator {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.625rem 1rem;
        background: #f3f4f6;
        border-radius: 0.5rem;
        font-size: 0.875rem;
        font-weight: 600;
        color: #1f2937;
        min-width: 160px;
        justify-content: center;
    }

    .pdf-viewer-container {
        background: white;
        border-radius: 1rem;
        overflow: hidden;
        box-shadow: 0 10px 35px rgba(0, 0, 0, 0.15);
        margin: 2rem auto;
        max-width: 1000px;
        border: 1px solid #e5e7eb;
    }

    .flipbook-container {
        width: 100%;
        min-height: 700px;
        background: #f9fafb;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem 0;
        overflow: visible;
    }

    .flipbook-spread {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        max-width: 850px;
        height: auto;
        position: relative;
        margin: 0 auto;
    }

    .flipbook-page {
        background: white;
        border-radius: 0.375rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        position: relative;
        transform-origin: center;
        transition: opacity 0.4s ease;
        width: 100%;
        height: auto;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        padding: 1rem;
    }

    .flipbook-page.left {
        opacity: 1;
    }

    .flipbook-page.right {
        display: none;
    }

    .flipbook-page.fade-out {
        opacity: 0;
    }

    .flipbook-page.fade-in {
        animation: fadeIn 0.4s ease;
    }

    @keyframes fadeIn {
        0% {
            opacity: 0;
        }
        100% {
            opacity: 1;
        }
    }

    .flipbook-page canvas {
        width: 100%;
        height: 100%;
        object-fit: contain;
        transition: transform 0.3s ease;
        image-rendering: -webkit-optimize-contrast;
        image-rendering: crisp-edges;
        -webkit-font-smoothing: subpixel-antialiased;
        -moz-osx-font-smoothing: grayscale;
        backface-visibility: hidden;
        -webkit-backface-visibility: hidden;
        filter: contrast(1.05) brightness(1.02);
    }

    .zoom-display {
        position: absolute;
        bottom: 1rem;
        right: 1rem;
        background: rgba(0, 0, 0, 0.6);
        color: white;
        padding: 0.5rem 0.75rem;
        border-radius: 0.375rem;
        font-size: 0.75rem;
        font-weight: 600;
        z-index: 10;
    }

    .page-number {
        position: absolute;
        bottom: 0.5rem;
        font-size: 0.75rem;
        color: #9ca3af;
        font-weight: 500;
    }

    .page-number-left {
        left: 0.75rem;
    }

    .page-number-right {
        right: 0.75rem;
    }

    .loading-spinner {
        display: inline-block;
        width: 50px;
        height: 50px;
        border: 4px solid rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        border-top-color: white;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }

    .loading-container {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 1rem;
    }

    .loading-text {
        color: #f3f4f6;
        font-size: 0.95rem;
        font-weight: 500;
    }

    .error-container {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 1rem;
        padding: 2rem;
        text-align: center;
    }

    .error-icon {
        width: 3rem;
        height: 3rem;
        color: #ef4444;
    }

    .error-message {
        color: #f3f4f6;
        font-size: 1rem;
        font-weight: 600;
    }

    .error-details {
        color: #d1d5db;
        font-size: 0.875rem;
    }

    /* Fullscreen Mode Styles */
    :fullscreen #flipbookContainer {
        display: flex;
        flex-direction: column;
        background: #1a1a1a;
        height: 100vh;
        overflow: hidden;
    }

    :fullscreen .flipbook-container {
        min-height: 100%;
        flex: 1;
        overflow-y: auto;
        overflow-x: hidden;
        padding: 60px 0 80px 0;
        background: #1a1a1a;
    }

    :fullscreen .flipbook-spread {
        min-height: 100vh;
    }

    .fullscreen-nav-bar {
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        height: 70px;
        background: rgba(0, 0, 0, 0.95);
        border-top: 1px solid #333;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 1rem;
        z-index: 9999;
        backdrop-filter: blur(10px);
    }

    .fullscreen-nav-bar button {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.625rem 1.25rem;
        background: var(--primary-light);
        color: white;
        border: none;
        border-radius: 0.5rem;
        cursor: pointer;
        font-size: 0.875rem;
        font-weight: 500;
        transition: all 0.2s ease;
    }

    .fullscreen-nav-bar button:hover:not(:disabled) {
        background: var(--primary-dark);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
    }

    .fullscreen-nav-bar button:disabled {
        background: #4b5563;
        cursor: not-allowed;
        opacity: 0.5;
    }

    .fullscreen-nav-bar button svg {
        width: 1.2rem;
        height: 1.2rem;
    }

    .fullscreen-page-info {
        color: white;
        font-size: 0.9rem;
        font-weight: 500;
        min-width: 120px;
        text-align: center;
    }

    @media (max-width: 768px) {
        .document-title {
            font-size: 1.5rem;
        }

        .flipbook-container {
            padding: 1rem 0;
        }

        .flipbook-spread {
            max-width: 100%;
        }

        .flipbook-page {
            padding: 1rem;
        }

        .pdf-controls {
            padding: 0.75rem;
            gap: 0.5rem;
        }

        .control-btn {
            padding: 0.5rem 0.75rem;
            font-size: 0.8rem;
        }

        .page-separator {
            display: none;
        }
    }
</style>
@endpush

@section('content')
<div class="pdf-viewer-wrapper">
    {{-- Header --}}
    <div class="document-header">
        <div class="breadcrumb-container">
            {{-- Breadcrumb --}}
            <div class="breadcrumb-list">
                <a href="{{ route('home') }}" class="breadcrumb-item" title="Go to Home">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
                    </svg>
                    PKKS
                </a>
                <span class="breadcrumb-separator">/</span>
                <a href="{{ route('categories.show', $document->category->slug) }}" class="breadcrumb-item" title="View category">
                    {{ $document->category->name }}
                </a>
                <span class="breadcrumb-separator">/</span>
                <span class="text-gray-600">{{ $document->title }}</span>
            </div>

            {{-- Title & Description --}}
            <div>
                <h1 class="document-title">{{ $document->title }}</h1>
                <div class="document-meta">
                    <span title="Category">{{ $document->category->name }}</span>
                    <span>•</span>
                    <span id="docPages" title="Total pages">Pages: <span id="totalPages">-</span></span>
                </div>
                @if($document->description)
                    <p class="document-description">{{ $document->description }}</p>
                @endif
            </div>
        </div>
    </div>

    {{-- Main Content --}}
    <div class="w-full px-4 sm:px-6 lg:px-8 py-8">
        {{-- PDF Controls --}}
        <div class="pdf-controls">
            <button id="prevPage" class="control-btn" title="Previous page (← arrow key)">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                <span>Previous</span>
            </button>

            <div class="page-separator"></div>

            <div class="page-indicator" title="Current page">
                Page <span id="currentPage">1</span> of <span id="totalPageCount">-</span>
            </div>

            <div class="page-separator"></div>

            <button id="nextPage" class="control-btn" title="Next page (→ arrow key)">
                <span>Next</span>
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </button>

            <div class="page-separator"></div>

            <button id="zoomIn" class="control-btn" title="Zoom in (+ key)">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7"></path>
                </svg>
            </button>

            <button id="zoomOut" class="control-btn" title="Zoom out (- key)">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM13 10H7"></path>
                </svg>
            </button>

            <div class="page-separator"></div>

            <button id="brightnessUp" class="control-btn" title="Increase brightness">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
            </button>

            <button id="brightnessDown" class="control-btn" title="Decrease brightness">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                </svg>
            </button>

            <div class="page-separator"></div>

            <button id="fullscreen" class="control-btn" title="Toggle fullscreen (F key)">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"></path>
                </svg>
            </button>
        </div>

        {{-- PDF Viewer --}}
        <div class="pdf-viewer-container" id="flipbookContainer">
            <div id="loading" class="flipbook-container">
                <div class="loading-container">
                    <div class="loading-spinner"></div>
                    <p class="loading-text">Loading PDF...</p>
                </div>
            </div>
            <div id="flipbookSpread" class="flipbook-spread" style="display: none;">
                <div class="flipbook-page left" id="leftPage">
                    <div class="page-number page-number-left" id="leftPageNum">1</div>
                </div>
            </div>
            
            <!-- Fullscreen Navigation Bar -->
            <div class="fullscreen-nav-bar" id="fullscreenNavBar" style="display: none;">
                <button id="fsn-prev" title="Previous page">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                    <span>Previous</span>
                </button>
                
                <div class="fullscreen-page-info">
                    Page <span id="fs-current-page">1</span> of <span id="fs-total-page">0</span>
                </div>
                
                <button id="fsn-next" title="Next page">
                    <span>Next</span>
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/pdfjs-dist@4.0.379/build/pdf.min.mjs" type="module"></script>
<script type="module">
    import * as pdfjsLib from 'https://unpkg.com/pdfjs-dist@4.0.379/build/pdf.min.mjs';

    pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://unpkg.com/pdfjs-dist@4.0.379/build/pdf.worker.min.mjs';

    const pdfUrl = '{{ $document->pdf_source }}';
    const loading = document.getElementById('loading');
    const flipbookSpread = document.getElementById('flipbookSpread');
    const leftPageEl = document.getElementById('leftPage');
    const leftPageNumEl = document.getElementById('leftPageNum');

    let pdfDoc = null;
    let currentPage = 1;
    let scale = 2;
    let baseScale = 2;
    let rendering = false;
    let canvases = {};
    let zoomLevel = 1.0;
    let brightness = 1.0;
    let contrast = 1.0;

    const prevButton = document.getElementById('prevPage');
    const nextButton = document.getElementById('nextPage');
    const zoomInButton = document.getElementById('zoomIn');
    const zoomOutButton = document.getElementById('zoomOut');
    const brightnessUpButton = document.getElementById('brightnessUp');
    const brightnessDownButton = document.getElementById('brightnessDown');
    const fullscreenButton = document.getElementById('fullscreen');
    const currentPageSpan = document.getElementById('currentPage');
    const totalPageCountSpan = document.getElementById('totalPageCount');
    const totalPagesSpan = document.getElementById('totalPages');
    const flipbookContainer = document.getElementById('flipbookContainer');

    async function renderPageToCanvas(pageNum, canvas) {
        if (!pdfDoc || pageNum < 1 || pageNum > pdfDoc.numPages) return;

        try {
            const page = await pdfDoc.getPage(pageNum);
            
            // Scale ditingkatkan sedikit untuk clarity lebih baik (3.5x)
            const renderScale = baseScale * 3.5;
            const viewport = page.getViewport({ scale: renderScale });

            canvas.width = viewport.width;
            canvas.height = viewport.height;

            // Optimasi canvas context untuk rendering berkualitas tinggi
            const ctx = canvas.getContext('2d', { alpha: false, willReadFrequently: false });
            ctx.imageSmoothingEnabled = true;
            ctx.imageSmoothingQuality = 'high';
            
            // Increase contrast dan clarity
            ctx.filter = 'contrast(1.1) brightness(1.02)';

            const renderContext = {
                canvasContext: ctx,
                viewport: viewport
            };

            // Render halaman dengan text layer untuk better readability
            await page.render(renderContext).promise;

            // Terapkan zoom level via CSS transform
            canvas.style.transform = `scale(${zoomLevel})`;
            canvas.style.transformOrigin = 'center center';
        } catch (error) {
            console.error('Error rendering page:', error);
        }
    }

    async function renderSpread(pageNum) {
        if (rendering || !pdfDoc || pageNum < 1 || pageNum > pdfDoc.numPages) return;
        rendering = true;

        // Create or get canvas for current page
        if (!canvases[pageNum]) {
            canvases[pageNum] = document.createElement('canvas');
            leftPageEl.innerHTML = '';
            leftPageEl.appendChild(canvases[pageNum]);
            const pageNumDiv = document.createElement('div');
            pageNumDiv.className = 'page-number page-number-left';
            pageNumDiv.textContent = pageNum;
            leftPageEl.appendChild(pageNumDiv);
        }

        // Render the page
        await renderPageToCanvas(pageNum, canvases[pageNum]);

        // Update page number display
        leftPageNumEl.textContent = pageNum;

        rendering = false;
        updateControls();
    }

    function updateControls() {
        currentPageSpan.textContent = currentPage;
        prevButton.disabled = currentPage <= 1;
        nextButton.disabled = currentPage >= pdfDoc.numPages;
    }

    function reApplyZoom() {
        // Apply zoom ke semua canvas yang sudah di-render
        Object.values(canvases).forEach(canvas => {
            canvas.style.transform = `scale(${zoomLevel})`;
            canvas.style.transformOrigin = 'center center';
        });
    }

    function updateZoomDisplay() {
        // Update display zoom level jika ada
        const zoomPercentage = Math.round(zoomLevel * 100);
        console.log('Zoom level: ' + zoomPercentage + '%');
    }

    function resetZoom() {
        zoomLevel = 1.0;
        updateZoomDisplay();
        reApplyZoom();
    }

    function applyBrightnessContrast() {
        // Apply brightness dan contrast ke semua canvas
        Object.values(canvases).forEach(canvas => {
            canvas.style.filter = `brightness(${brightness}) contrast(${contrast})`;
        });
    }

    zoomInButton.addEventListener('click', () => {
        zoomLevel = Math.min(3.0, zoomLevel + 0.2);
        updateZoomDisplay();
        reApplyZoom();
    });

    zoomOutButton.addEventListener('click', () => {
        zoomLevel = Math.max(0.8, zoomLevel - 0.2);
        updateZoomDisplay();
        reApplyZoom();
    });

    brightnessUpButton.addEventListener('click', () => {
        brightness = Math.min(1.5, brightness + 0.1);
        console.log('Brightness: ' + Math.round(brightness * 100) + '%');
        applyBrightnessContrast();
    });

    brightnessDownButton.addEventListener('click', () => {
        brightness = Math.max(0.5, brightness - 0.1);
        console.log('Brightness: ' + Math.round(brightness * 100) + '%');
        applyBrightnessContrast();
    });

    prevButton.addEventListener('click', () => {
        if (currentPage <= 1) return;
        currentPage--;
        resetZoom();
        leftPageEl.classList.remove('fade-in');
        void leftPageEl.offsetWidth;
        leftPageEl.classList.add('fade-in');
        renderSpread(currentPage);
    });

    nextButton.addEventListener('click', () => {
        if (currentPage >= pdfDoc.numPages) return;
        currentPage++;
        resetZoom();
        leftPageEl.classList.remove('fade-in');
        void leftPageEl.offsetWidth;
        leftPageEl.classList.add('fade-in');
        renderSpread(currentPage);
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

    // Fullscreen enter/exit handlers
    document.addEventListener('fullscreenchange', () => {
        const fullscreenNavBar = document.getElementById('fullscreenNavBar');
        const fsnPrev = document.getElementById('fsn-prev');
        const fsnNext = document.getElementById('fsn-next');
        const fsCurrentPage = document.getElementById('fs-current-page');
        const fsTotalPage = document.getElementById('fs-total-page');

        if (document.fullscreenElement) {
            // Enter fullscreen mode
            fullscreenNavBar.style.display = 'flex';
            fsTotalPage.textContent = pdfDoc.numPages;
            
            // Update fullscreen nav bar on page change
            function updateFullscreenNav() {
                fsCurrentPage.textContent = currentPage;
                fsnPrev.disabled = currentPage <= 1;
                fsnNext.disabled = currentPage >= pdfDoc.numPages;
            }
            
            updateFullscreenNav();
            
            // Fullscreen prev button
            fsnPrev.addEventListener('click', () => {
                if (currentPage <= 1) return;
                prevButton.click();
                updateFullscreenNav();
            });
            
            // Fullscreen next button
            fsnNext.addEventListener('click', () => {
                if (currentPage >= pdfDoc.numPages) return;
                nextButton.click();
                updateFullscreenNav();
            });
            
            // Store update function globally for page change updates
            window.updateFullscreenNav = updateFullscreenNav;
        } else {
            // Exit fullscreen mode
            fullscreenNavBar.style.display = 'none';
            delete window.updateFullscreenNav;
        }
    });

    // Keyboard navigation
    document.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowLeft' && currentPage > 1) {
            prevButton.click();
            if (window.updateFullscreenNav) window.updateFullscreenNav();
        } else if (e.key === 'ArrowRight' && currentPage < pdfDoc.numPages) {
            nextButton.click();
            if (window.updateFullscreenNav) window.updateFullscreenNav();
        } else if (e.key === '+' || e.key === '=') {
            zoomInButton.click();
        } else if (e.key === '-') {
            zoomOutButton.click();
        } else if (e.key === 'Escape' && document.fullscreenElement) {
            document.exitFullscreen();
        }
    });

    // Load PDF
    const loadingTask = pdfjsLib.getDocument(pdfUrl);
    loadingTask.promise.then(pdf => {
        pdfDoc = pdf;
        totalPagesSpan.textContent = pdf.numPages;
        totalPageCountSpan.textContent = pdf.numPages;
        loading.style.display = 'none';
        flipbookSpread.style.display = 'flex';
        renderSpread(currentPage);
    }).catch(error => {
        loading.innerHTML = `
            <div class="error-container">
                <svg class="error-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <p class="error-message">Error loading PDF</p>
                <p class="error-details">${error.message}</p>
            </div>
        `;
        console.error('Error loading PDF:', error);
    });
</script>
@endpush
