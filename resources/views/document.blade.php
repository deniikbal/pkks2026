@extends('home')

@section('title', $document->title . ' - ' . config('app.name'))

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/pdfjs-dist@4.0.379/web/pdf_viewer.css">
<style>
    :root {
        --primary: #06b6d4;
        --primary-dark: #0891b2;
        --primary-light: #22d3ee;
        --bg-light: #f8fafc;
        --bg-secondary: #f1f5f9;
        --bg-tertiary: #e2e8f0;
        --text-dark: #0f172a;
        --text-muted: #64748b;
        --accent: #10b981;
        --accent-secondary: #14b8a6;
        --border-light: #e2e8f0;
    }

    .pdf-viewer-wrapper {
        min-height: 100vh;
        background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 50%, #bae6fd 100%);
    }

    .document-header {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-bottom: 2px solid var(--border-light);
        padding: 1.5rem 0;
        margin-bottom: 2rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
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
        margin-bottom: 1.5rem;
        flex-wrap: wrap;
        background: var(--bg-secondary);
        padding: 0.75rem 1rem;
        border-radius: 0.25rem;
        border: 1px solid var(--border-light);
    }

    .breadcrumb-item {
        display: inline-flex;
        align-items: center;
    }

    .breadcrumb-item a {
        color: var(--text-dark);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        transition: all 0.2s;
        font-weight: 500;
        white-space: nowrap;
        padding: 0.375rem 0.75rem;
        background: white;
        border-radius: 0.25rem;
        border: 1px solid var(--border-light);
    }

    .breadcrumb-item a:hover {
        background: var(--primary);
        color: white;
        border-color: var(--primary);
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(6, 182, 212, 0.2);
    }

    .breadcrumb-item a svg {
        flex-shrink: 0;
        width: 1rem;
        height: 1rem;
    }

    .breadcrumb-separator {
        color: var(--text-muted);
        margin: 0 0.25rem;
        font-size: 1rem;
    }

    .breadcrumb-current {
        display: inline-flex;
        align-items: center;
        padding: 0.375rem 0.75rem;
        background: var(--primary);
        color: white;
        font-weight: 600;
        border-radius: 0.25rem;
        white-space: nowrap;
    }

    .document-title {
        font-size: 2rem;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 0.5rem;
        line-height: 1.2;
    }

    .document-meta {
        display: flex;
        align-items: center;
        gap: 1rem;
        color: var(--text-muted);
        font-size: 0.875rem;
        flex-wrap: wrap;
    }

    .document-description {
        color: var(--text-muted);
        margin-top: 0.75rem;
        font-size: 0.95rem;
        line-height: 1.6;
    }

    .pdf-controls {
        background: white;
        backdrop-filter: blur(10px);
        border: 2px solid var(--border-light);
        border-radius: 0.25rem;
        padding: 1rem;
        display: flex;
        gap: 0.75rem;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        box-shadow: 0 4px 16px rgba(6, 182, 212, 0.1);
        margin: 0 auto 1.5rem;
        max-width: 1000px;
    }

    .control-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.625rem 1rem;
        background: var(--primary);
        color: white;
        border: none;
        border-radius: 0.25rem;
        cursor: pointer;
        font-size: 0.875rem;
        font-weight: 600;
        transition: all 0.2s ease;
        white-space: nowrap;
    }

    .control-btn:hover:not(:disabled) {
        background: var(--primary-dark);
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(6, 182, 212, 0.3);
    }

    .control-btn:disabled {
        background: #cbd5e1;
        cursor: not-allowed;
        opacity: 0.5;
    }

    .control-btn svg {
        width: 1rem;
        height: 1rem;
    }

    .page-separator {
        height: 1.5rem;
        width: 2px;
        background: var(--border-light);
    }

    .page-indicator {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.625rem 1rem;
        background: var(--bg-secondary);
        border: 2px solid var(--border-light);
        border-radius: 0.25rem;
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--text-dark);
        min-width: 160px;
        justify-content: center;
    }

    .pdf-viewer-container {
        background: white;
        backdrop-filter: blur(10px);
        border-radius: 0.25rem;
        overflow: hidden;
        box-shadow: 0 8px 32px rgba(6, 182, 212, 0.15);
        margin: 2rem auto;
        max-width: 1000px;
        border: 2px solid var(--border-light);
    }

    .flipbook-container {
        width: 100%;
        min-height: 700px;
        background: #f8fafc;
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: flex-start;
        padding: 2rem 0;
        overflow: visible;
        gap: 2rem;
    }

    .flipbook-spread {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: flex-start;
        width: 100%;
        max-width: 850px;
        height: auto;
        position: relative;
        margin: 0 auto;
        gap: 2rem;
    }

    .flipbook-page {
        background: white;
        border-radius: 0.25rem;
        box-shadow: 0 4px 20px rgba(6, 182, 212, 0.15);
        border: 2px solid var(--border-light);
        position: relative;
        width: 100%;
        height: auto;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        margin-bottom: 2rem;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        overflow: hidden;
    }

    .flipbook-page:first-child {
        margin-top: 1.5rem;
    }

    .flipbook-page:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 32px rgba(6, 182, 212, 0.25);
        border-color: var(--primary-light);
    }

    .flipbook-page.left {
        opacity: 1;
    }

    .page-wrapper {
        width: 100%;
        position: relative;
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
        top: 1rem;
        right: 1rem;
        font-size: 0.875rem;
        color: white;
        font-weight: 600;
        background: linear-gradient(135deg, var(--primary), var(--accent));
        padding: 0.375rem 0.75rem;
        border-radius: 0.25rem;
        z-index: 10;
        box-shadow: 0 2px 12px rgba(6, 182, 212, 0.3);
    }

    .scroll-progress {
        position: fixed;
        top: 0;
        left: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--primary), var(--primary-light), var(--accent));
        z-index: 1000;
        transition: width 0.1s ease;
    }

    .current-page-indicator {
        position: fixed;
        bottom: 100px;
        right: 2rem;
        background: white;
        backdrop-filter: blur(10px);
        color: var(--text-dark);
        padding: 0.75rem 1.25rem;
        border-radius: 0.25rem;
        font-size: 0.875rem;
        font-weight: 600;
        box-shadow: 0 4px 20px rgba(6, 182, 212, 0.2);
        border: 2px solid var(--border-light);
        z-index: 100;
    }

    .loading-spinner {
        display: inline-block;
        width: 50px;
        height: 50px;
        border: 4px solid var(--border-light);
        border-radius: 50%;
        border-top-color: var(--primary);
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
        color: var(--text-dark);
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
        color: var(--text-dark);
        font-size: 1rem;
        font-weight: 600;
    }

    .error-details {
        color: var(--text-muted);
        font-size: 0.875rem;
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
                <div class="breadcrumb-item">
                    <a href="{{ route('home') }}" title="Go to Home">
                        <svg fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
                        </svg>
                        PKKS
                    </a>
                </div>
                
                <span class="breadcrumb-separator">
                    <svg fill="currentColor" viewBox="0 0 20 20" style="width: 1rem; height: 1rem;">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                    </svg>
                </span>
                
                <div class="breadcrumb-item">
                    <a href="{{ route('categories.show', $document->category->slug) }}" title="View category">
                        {{ $document->category->name }}
                    </a>
                </div>
                
                <span class="breadcrumb-separator">
                    <svg fill="currentColor" viewBox="0 0 20 20" style="width: 1rem; height: 1rem;">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                    </svg>
                </span>
                
                <span class="breadcrumb-current">{{ $document->title }}</span>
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
            <button id="prevPage" class="control-btn" title="Previous page (← key)">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                <span>Previous</span>
            </button>

            <div class="page-separator"></div>

            <div class="page-indicator" title="Current visible page">
                Page <span id="currentPage">1</span> of <span id="totalPageCount">-</span>
            </div>

            <div class="page-separator"></div>

            <button id="nextPage" class="control-btn" title="Next page (→ key)">
                <span>Next</span>
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </button>

            <div class="page-separator"></div>

            <button id="zoomIn" class="control-btn" title="Zoom in (+ / = key)">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7"></path>
                </svg>
                <span>Zoom In</span>
            </button>

            <button id="zoomOut" class="control-btn" title="Zoom out (- key)">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM13 10H7"></path>
                </svg>
                <span>Zoom Out</span>
            </button>
        </div>

        {{-- Scroll Progress Bar --}}
        <div class="scroll-progress" id="scrollProgress" style="width: 0%;"></div>

        {{-- Current Page Indicator (Fixed Position) --}}
        <div class="current-page-indicator" id="currentPageFloat" style="display: none;">
            Page <span id="currentScrollPage">1</span> of <span id="totalScrollPages">0</span>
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
                {{-- Pages will be dynamically added here --}}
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
    const flipbookContainer = document.getElementById('flipbookContainer');
    const scrollProgress = document.getElementById('scrollProgress');
    const currentPageFloat = document.getElementById('currentPageFloat');
    const currentScrollPage = document.getElementById('currentScrollPage');
    const totalScrollPages = document.getElementById('totalScrollPages');

    let pdfDoc = null;
    let currentVisiblePage = 1;
    let scale = 1.5;
    let zoomLevel = 1.0;
    let pageElements = [];
    let isRendering = false;

    const prevButton = document.getElementById('prevPage');
    const nextButton = document.getElementById('nextPage');
    const zoomInButton = document.getElementById('zoomIn');
    const zoomOutButton = document.getElementById('zoomOut');
    const currentPageSpan = document.getElementById('currentPage');
    const totalPageCountSpan = document.getElementById('totalPageCount');
    const totalPagesSpan = document.getElementById('totalPages');

    // Render single page to canvas
    async function renderPage(pageNum) {
        if (!pdfDoc || pageNum < 1 || pageNum > pdfDoc.numPages) return null;

        try {
            const page = await pdfDoc.getPage(pageNum);
            const viewport = page.getViewport({ scale: scale * 2 });

            const canvas = document.createElement('canvas');
            canvas.width = viewport.width;
            canvas.height = viewport.height;

            const ctx = canvas.getContext('2d', { alpha: false, willReadFrequently: false });
            ctx.imageSmoothingEnabled = true;
            ctx.imageSmoothingQuality = 'high';

            await page.render({
                canvasContext: ctx,
                viewport: viewport
            }).promise;

            return canvas;
        } catch (error) {
            console.error(`Error rendering page ${pageNum}:`, error);
            return null;
        }
    }

    // Render all pages
    async function renderAllPages() {
        if (!pdfDoc || isRendering) return;
        isRendering = true;

        flipbookSpread.innerHTML = '';
        pageElements = [];

        for (let pageNum = 1; pageNum <= pdfDoc.numPages; pageNum++) {
            // Create page wrapper
            const pageWrapper = document.createElement('div');
            pageWrapper.className = 'flipbook-page';
            pageWrapper.dataset.page = pageNum;

            // Add page number badge
            const pageNumBadge = document.createElement('div');
            pageNumBadge.className = 'page-number';
            pageNumBadge.textContent = `Page ${pageNum}`;
            pageWrapper.appendChild(pageNumBadge);

            // Create loading placeholder
            const placeholder = document.createElement('div');
            placeholder.style.cssText = 'min-height: 400px; display: flex; align-items: center; justify-content: center; color: #94a3b8;';
            placeholder.textContent = `Loading page ${pageNum}...`;
            pageWrapper.appendChild(placeholder);

            flipbookSpread.appendChild(pageWrapper);
            pageElements.push(pageWrapper);

            // Render page asynchronously
            renderPage(pageNum).then(canvas => {
                if (canvas) {
                    placeholder.remove();
                    pageWrapper.appendChild(canvas);
                    applyZoom(canvas);
                }
            });
        }

        isRendering = false;
        setupScrollTracking();
    }

    // Apply zoom to canvas
    function applyZoom(canvas) {
        if (!canvas) return;
        canvas.style.transform = `scale(${zoomLevel})`;
        canvas.style.transformOrigin = 'center center';
    }

    // Apply zoom to all canvases
    function applyZoomToAll() {
        pageElements.forEach(pageEl => {
            const canvas = pageEl.querySelector('canvas');
            if (canvas) {
                applyZoom(canvas);
            }
        });
    }

    // Setup scroll tracking
    function setupScrollTracking() {
        const container = document.querySelector('.flipbook-container') || window;
        
        container.addEventListener('scroll', updateScrollProgress, { passive: true });
        window.addEventListener('scroll', updateScrollProgress, { passive: true });
    }

    // Update scroll progress and current page
    function updateScrollProgress() {
        const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
        const scrollHeight = document.documentElement.scrollHeight - window.innerHeight;
        const scrollPercentage = (scrollTop / scrollHeight) * 100;
        
        scrollProgress.style.width = Math.min(scrollPercentage, 100) + '%';

        // Detect current visible page
        let foundPage = 1;
        pageElements.forEach((pageEl, index) => {
            const rect = pageEl.getBoundingClientRect();
            if (rect.top <= window.innerHeight / 2 && rect.bottom >= window.innerHeight / 2) {
                foundPage = index + 1;
            }
        });

        if (foundPage !== currentVisiblePage) {
            currentVisiblePage = foundPage;
            updatePageIndicators();
        }
    }

    // Update page indicators
    function updatePageIndicators() {
        currentPageSpan.textContent = currentVisiblePage;
        currentScrollPage.textContent = currentVisiblePage;
        prevButton.disabled = currentVisiblePage <= 1;
        nextButton.disabled = currentVisiblePage >= pdfDoc.numPages;
    }

    // Scroll to specific page
    function scrollToPage(pageNum) {
        if (pageNum < 1 || pageNum > pdfDoc.numPages) return;
        
        const pageEl = pageElements[pageNum - 1];
        if (pageEl) {
            pageEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }

    // Zoom controls
    zoomInButton.addEventListener('click', () => {
        zoomLevel = Math.min(3.0, zoomLevel + 0.2);
        applyZoomToAll();
        console.log('Zoom: ' + Math.round(zoomLevel * 100) + '%');
    });

    zoomOutButton.addEventListener('click', () => {
        zoomLevel = Math.max(0.5, zoomLevel - 0.2);
        applyZoomToAll();
        console.log('Zoom: ' + Math.round(zoomLevel * 100) + '%');
    });

    // Navigation controls
    prevButton.addEventListener('click', () => {
        if (currentVisiblePage <= 1) return;
        scrollToPage(currentVisiblePage - 1);
    });

    nextButton.addEventListener('click', () => {
        if (currentVisiblePage >= pdfDoc.numPages) return;
        scrollToPage(currentVisiblePage + 1);
    });

    // Keyboard navigation
    document.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowLeft') {
            prevButton.click();
        } else if (e.key === 'ArrowRight') {
            nextButton.click();
        } else if (e.key === '+' || e.key === '=') {
            zoomInButton.click();
        } else if (e.key === '-') {
            zoomOutButton.click();
        }
    });

    // Load PDF
    const loadingTask = pdfjsLib.getDocument(pdfUrl);
    loadingTask.promise.then(pdf => {
        pdfDoc = pdf;
        totalPagesSpan.textContent = pdf.numPages;
        totalPageCountSpan.textContent = pdf.numPages;
        totalScrollPages.textContent = pdf.numPages;
        
        loading.style.display = 'none';
        flipbookSpread.style.display = 'flex';
        currentPageFloat.style.display = 'block';
        
        // Render all pages
        renderAllPages();
        
        // Initialize page indicators
        updatePageIndicators();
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
