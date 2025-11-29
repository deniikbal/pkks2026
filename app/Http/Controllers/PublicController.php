<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PublicController extends Controller
{
    public function index()
    {
        $categories = Category::query()
            ->where('is_active', true)
            ->withCount('activeDocuments')
            ->orderBy('order')
            ->get();

        return view('home-index', compact('categories'));
    }

    public function category(Category $category)
    {
        if (! $category->is_active) {
            abort(404);
        }

        $documents = $category->activeDocuments()
            ->when(request('search'), function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->paginate(12);

        return view('category', compact('category', 'documents'));
    }

    public function document(Document $document)
    {
        if (! $document->is_active) {
            abort(404);
        }

        if (! $document->hasFile() && ! $document->hasLink()) {
            abort(404, 'No PDF source available');
        }

        return view('document', compact('document'));
    }

    /**
     * Serve PDF file from storage with proper headers
     */
    public function serveDocumentPdf(Document $document)
    {
        if (! $document->is_active) {
            abort(404);
        }

        if (! $document->hasFile()) {
            // Jika menggunakan link eksternal, redirect ke sana
            if ($document->hasLink()) {
                return redirect($document->link);
            }
            abort(404, 'No PDF file available');
        }

        // Get file from storage
        $disk = Storage::disk('public');

        if (! $disk->exists($document->file)) {
            abort(404, 'File not found');
        }

        // Return file with proper headers untuk PDF viewer
        $content = $disk->get($document->file);

        return response($content, 200)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="' . basename($document->file) . '"')
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0')
            ->header('Access-Control-Allow-Origin', '*');
    }
}
