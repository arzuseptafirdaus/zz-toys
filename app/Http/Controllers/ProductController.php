<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function indexHome()
    {
        $bestSellers = Product::where('category', 'best_seller')->latest()->take(4)->get();
        $mainanLaki = Product::where('category', 'mainan_laki')->latest()->take(4)->get();
        $mainanPerempuan = Product::where('category', 'mainan_perempuan')->latest()->take(4)->get();
        $activeEvents = Event::where('is_active', true)->latest()->get();

        return view('website.pages.home', compact(
            'bestSellers',
            'mainanLaki',
            'mainanPerempuan',
            'activeEvents'
        ));
    }

    public function indexProducts(Request $request)
    {
        $query = Product::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        $products = $query->latest()->paginate(8)->withQueryString();

        return view('website.pages.product', compact('products'));
    }

    public function show($slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();

        return view('website.pages.detail', compact('product'));
    }
}