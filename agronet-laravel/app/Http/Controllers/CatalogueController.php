<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CatalogueController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::query()
            ->with(['category', 'store'])
            ->active()
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->where(function ($search) use ($request) {
                    $search->where('name', 'like', '%' . $request->string('q')->trim() . '%')
                        ->orWhere('short_description', 'like', '%' . $request->string('q')->trim() . '%');
                });
            })
            ->when($request->integer('category'), fn ($query, $category) => $query->where('category_id', $category))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('catalogue.index', [
            'products' => $products,
            'categories' => Category::query()->active()->orderBy('position')->get(),
        ]);
    }
}
