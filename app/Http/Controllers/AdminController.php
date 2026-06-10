<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalPortfolios = Portfolio::count();
        $activePortfolios = Portfolio::active()->count();
        $categories = Portfolio::distinct()->pluck('category');
        $recentPortfolios = Portfolio::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalPortfolios',
            'activePortfolios',
            'categories',
            'recentPortfolios'
        ));
    }

    public function index()
    {
        $portfolios = Portfolio::ordered()->get();

        return view('admin.portfolios.index', compact('portfolios'));
    }

    public function create()
    {
        return view('admin.portfolios.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $filename);
            $validated['image'] = $filename;
        }

        $validated['is_active'] = $request->has('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        Portfolio::create($validated);

        return redirect()->route('portfolios.index')
            ->with('success', 'Portfolio berhasil ditambahkan!');
    }

    public function edit(Portfolio $portfolio)
    {
        return view('admin.portfolios.edit', compact('portfolio'));
    }

    public function update(Request $request, Portfolio $portfolio)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image if it's not a default portfolio image
            $oldImage = public_path('images/' . $portfolio->image);
            if (file_exists($oldImage) && !str_starts_with($portfolio->image, 'Porto-')) {
                unlink($oldImage);
            }

            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $filename);
            $validated['image'] = $filename;
        }

        $validated['is_active'] = $request->has('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $portfolio->update($validated);

        return redirect()->route('portfolios.index')
            ->with('success', 'Portfolio berhasil diperbarui!');
    }

    public function destroy(Portfolio $portfolio)
    {
        // Delete image file if it's not a default portfolio image
        $imagePath = public_path('images/' . $portfolio->image);
        if (file_exists($imagePath) && !str_starts_with($portfolio->image, 'Porto-')) {
            unlink($imagePath);
        }

        $portfolio->delete();

        return redirect()->route('portfolios.index')
            ->with('success', 'Portfolio berhasil dihapus!');
    }

    public function toggleStatus(Portfolio $portfolio)
    {
        $portfolio->update(['is_active' => !$portfolio->is_active]);

        return response()->json([
            'success' => true,
            'is_active' => $portfolio->is_active,
        ]);
    }
}
