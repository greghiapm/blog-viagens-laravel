<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TagController extends Controller
{
    public function index(): View
    {
        return view('admin.tags', ['tags' => Tag::withCount('posts')->orderBy('name')->get()]);
    }

    public function update(Request $request, Tag $tag): RedirectResponse
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:40']]);
        $slug = Str::slug($data['name']);

        if ($slug === '' || Tag::where('slug', $slug)->whereKeyNot($tag->id)->exists()) {
            throw ValidationException::withMessages(['name' => 'Já existe uma tag com esse nome, ou o nome não tem letras.']);
        }
        $tag->update(['name' => $data['name'], 'slug' => $slug]);

        return to_route('admin.tags.index')->with('status', 'Tag salva.');
    }

    public function destroy(Tag $tag): RedirectResponse
    {
        $tag->delete();

        return to_route('admin.tags.index')->with('status', 'Tag excluída. Os posts continuam no ar.');
    }
}
