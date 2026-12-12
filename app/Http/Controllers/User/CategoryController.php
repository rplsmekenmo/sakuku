<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::where(function ($query) {
            $query->where(function ($q) {
                $q->whereNull('user_id')
                    ->where('is_default', true);
            });

            $query->orWhere('user_id', Auth::id());
        })
            ->latest()
            ->paginate(10);

        return view('user.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('user.categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'type' => 'required|in:income,expense',
            'icon' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:20',
        ]);

        Category::create([
            'user_id' => Auth::id(),
            'name' => $validated['name'],
            'type' => $validated['type'],
            'icon' => $validated['icon'] ?? null,
            'color' => $validated['color'] ?? null,
            'is_default' => false,
        ]);

        return redirect()
            ->route('user.categories.index')
            ->with('success', 'Kategori personal berhasil ditambahkan.');
    }

    public function edit(Category $category)
    {
        $category = Category::where('user_id', Auth::id())
            ->findOrFail($category->id);

        return view('user.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $category = Category::where('user_id', Auth::id())
            ->findOrFail($category->id);

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'type' => 'required|in:income,expense',
            'icon' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:20',
        ]);

        $category->update($validated);

        return redirect()
            ->route('user.categories.index')
            ->with('success', 'Kategori personal berhasil diperbarui.');
    }

    public function destroy(Category $category)
    {
        $category = Category::where('user_id', Auth::id())
            ->findOrFail($category->id);

        $category->delete();

        return redirect()
            ->route('user.categories.index')
            ->with('success', 'Kategori personal berhasil dihapus.');
    }
}
