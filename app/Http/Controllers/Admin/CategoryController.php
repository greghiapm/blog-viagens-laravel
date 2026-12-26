<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.categories', ['categories' => Category::withCount('posts')->orderBy('name')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        Category::create($this->data($request));

        return to_route('admin.categories.index')->with('status', 'Categoria criada.');
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $category->update($this->data($request, $category));

        return to_route('admin.categories.index')->with('status', 'Categoria salva.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->posts()->exists()) {
            return back()->with('warning', 'Esta categoria tem posts. Mude os posts de categoria antes de excluir.');
        }
        $category->delete();

        return to_route('admin.categories.index')->with('status', 'Categoria excluída.');
    }

    private function data(Request $request, ?Category $category = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:60'],
            'description' => ['nullable', 'string', 'max:200'],
        ]);
        $data['slug'] = Str::slug($data['name']);

        if ($data['slug'] === '' || Category::where('slug', $data['slug'])->when($category, fn ($q) => $q->whereKeyNot($category->id))->exists()) {
            throw ValidationException::withMessages(['name' => 'Já existe uma categoria com esse nome, ou o nome não tem letras.']);
        }

        return $data;
    }
}
