<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.users.index', [
            'users' => User::visibleTo($request->user())->withCount('posts')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.users.form', ['user' => new User]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->data($request);
        $user = new User($data);
        $user->role = Role::from($data['role']);
        $user->save();

        return to_route('admin.users.index')->with('status', 'Usuário criado.');
    }

    public function edit(Request $request, User $user): View
    {
        abort_if($request->user()->isDemo() && ! str_ends_with($user->email, '@example.com'), 404);

        return view('admin.users.form', ['user' => $user]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $this->data($request, $user);
        $role = Role::from($data['role']);

        if ($user->is($request->user()) && $role !== Role::Admin) {
            return back()->with('warning', 'Você não pode tirar o seu próprio acesso de administrador.');
        }
        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }
        $user->fill($data);
        $user->role = $role;
        $user->save();

        return to_route('admin.users.index')->with('status', 'Usuário salvo.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->with('warning', 'Você não pode excluir a sua própria conta.');
        }
        if ($user->posts()->exists()) {
            return back()->with('warning', 'Este usuário tem posts. Exclua os posts antes de excluir a conta.');
        }
        $user->delete();

        return to_route('admin.users.index')->with('status', 'Usuário excluído.');
    }

    private function data(Request $request, ?User $user = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users')->ignore($user)],
            'bio' => ['nullable', 'string', 'max:300'],
            'role' => ['required', Rule::enum(Role::class)->only(Role::assignable())],
            'password' => [$user ? 'nullable' : 'required', Password::min(8)],
        ], attributes: ['role' => 'papel']);
    }
}
