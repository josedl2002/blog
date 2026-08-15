<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the categories.
     */
    public function index(Request $request)
    {
        $categories = Category::withCount('posts')->orderBy('name')->get();

        $editing = null;
        if ($request->query('edit')) {
            $editing = $categories->firstWhere('id', (int) $request->query('edit'));
        }

        return view('admin.categories.index', [
            'categories' => $categories,
            'editing' => $editing,
        ]);
    }

    /**
     * Store a newly created category in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        Category::create([
            'name' => $data['name'],
            'slug' => $this->uniqueSlug($data['name']),
        ]);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Categoría creada correctamente.');
    }

    /**
     * Update the specified category in storage.
     */
    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $category->update([
            'name' => $data['name'],
            'slug' => $this->uniqueSlug($data['name'], $category),
        ]);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Categoría actualizada correctamente.');
    }

    /**
     * Remove the specified category from storage.
     */
    public function destroy(Category $category)
    {
        if ($category->posts()->exists()) {
            return redirect()->route('admin.categories.index')
                ->with('error', 'No se puede eliminar una categoría que tiene posts.');
        }

        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Categoría eliminada correctamente.');
    }

    /**
     * Generate a unique slug for a category.
     */
    protected function uniqueSlug(string $name, ?Category $ignore = null): string
    {
        $base = str()->slug($name);
        $slug = $base;
        $i = 1;

        while (Category::where('slug', $slug)->when($ignore, fn ($q) => $q->where('id', '!=', $ignore->id))->exists()) {
            $slug = $base.'-'.($i++);
        }

        return $slug;
    }
}
