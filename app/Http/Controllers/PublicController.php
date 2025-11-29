<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Document;
use Illuminate\Http\Request;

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
}
