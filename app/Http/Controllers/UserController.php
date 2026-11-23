<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\ArticleRating;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $users = User::query()
            ->withCount([
                'articles as articles_count' => fn ($query) => $query->whereNull('deleted_at'),
            ])
            ->when($request->filled('q'), function ($query) use ($request) {
                $keyword = '%'.$request->string('q')->trim().'%';

                $query->where(function ($query) use ($keyword) {
                    $query->where('name', 'like', $keyword)
                        ->orWhere('username', 'like', $keyword)
                        ->orWhere('email', 'like', $keyword);
                });
            })
            ->when($request->filled('role'), function ($query) use ($request) {
                $query->where('role', $request->string('role'));
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('dashboard.users.index', compact('users'));
    }

    public function create(): View
    {
        return view('dashboard.users.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:50', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', 'in:admin,staff'],
        ]);

        User::create([
            'name' => $validated['name'],
            'username' => strtoupper($validated['username']),
            'email' => strtolower($validated['email']),
            'password' => $validated['password'],
            'role' => $validated['role'],
        ]);

        return redirect()
            ->route('dashboard.users.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        return view('dashboard.users.edit', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:50', "unique:users,username,{$user->id}"],
            'email' => ['required', 'email', 'max:255', "unique:users,email,{$user->id}"],
            'password' => ['nullable', 'string', 'min:8'],
            'role' => ['required', 'in:admin,staff'],
        ]);

        if ($validated['role'] !== $user->role) {
            if (auth()->id() === $user->id) {
                return back()
                    ->withErrors(['role' => 'Anda tidak dapat mengubah role akun sendiri.'])
                    ->withInput();
            }

            if ($user->isAdmin() && ! User::where('role', User::ROLE_ADMIN)->whereKeyNot($user->id)->exists()) {
                return back()
                    ->withErrors(['role' => 'Admin terakhir tidak dapat diturunkan menjadi staff.'])
                    ->withInput();
            }
        }

        $user->name = $validated['name'];
        $user->username = strtoupper($validated['username']);
        $user->email = strtolower($validated['email']);
        $user->role = $validated['role'];

        if (! empty($validated['password'])) {
            $user->password = $validated['password'];
        }

        $user->save();

        return redirect()
            ->route('dashboard.users.index')
            ->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        abort_if(auth()->id() === $user->id, 400, 'Anda tidak dapat menghapus akun sendiri.');

        $articles = Article::withTrashed()->where('user_id', $user->id)->with('images')->get();

        foreach ($articles as $article) {
            foreach ($article->images as $image) {
                Storage::disk('public')->delete($image->path);
            }

            Storage::disk('public')->deleteDirectory('articles/'.$article->id);
            $article->images()->delete();

            if (! $article->trashed()) {
                $article->delete();
            }
        }

        ArticleRating::whereIn('article_id', $articles->pluck('id'))->delete();
        ArticleRating::where('user_id', $user->id)->delete();
        $user->delete();

        return redirect()
            ->route('dashboard.users.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }
}
