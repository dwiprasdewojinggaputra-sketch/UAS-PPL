<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class GuruController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->input('search');

        $guru = Teacher::with('user')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('specialty', 'like', "%{$search}%")
                        ->orWhere('university', 'like', "%{$search}%");
                });
            })
            ->withCount('courses')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalGuru = Teacher::count();

        return view('pages.admin.guru.index', compact('guru', 'search', 'totalGuru'));
    }

    public function create(): View
    {
        $users = User::where('role', 'guru')->whereDoesntHave('teacherProfile')->get();

        return view('pages.admin.guru.create', compact('users'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'title' => ['required', 'string', 'max:100'],
            'specialty' => ['required', 'string', 'max:100'],
            'university' => ['required', 'string', 'max:150'],
            'bio' => ['required', 'string'],
            'rating' => ['required', 'numeric', 'min:1', 'max:5'],
            'experience_years' => ['required', 'integer', 'min:1'],
            'is_featured' => ['boolean'],
            // Optional new user account
            'create_account' => ['nullable', 'boolean'],
            'email' => ['nullable', 'email', 'unique:users,email', 'required_if:create_account,1'],
            'password' => ['nullable', 'required_if:create_account,1', Password::min(6)],
        ], [
            'name.required' => 'Nama guru wajib diisi.',
            'title.required' => 'Gelar / titel wajib diisi.',
            'specialty.required' => 'Spesialisasi wajib diisi.',
            'university.required' => 'Universitas wajib diisi.',
            'bio.required' => 'Bio wajib diisi.',
        ]);

        $userId = null;

        if ($request->boolean('create_account') && $request->filled('email')) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'role' => 'guru',
                'password' => Hash::make($validated['password']),
            ]);
            $userId = $user->id;
        }

        Teacher::create([
            'user_id' => $userId,
            'name' => $validated['name'],
            'title' => $validated['title'],
            'specialty' => $validated['specialty'],
            'university' => $validated['university'],
            'bio' => $validated['bio'],
            'rating' => $validated['rating'],
            'experience_years' => $validated['experience_years'],
            'is_featured' => $request->boolean('is_featured'),
        ]);

        return redirect()->route('admin.guru.index')
            ->with('success', "Profil guru \"{$validated['name']}\" berhasil ditambahkan.");
    }

    public function show(Teacher $guru): View
    {
        $guru->load('courses.category', 'courses.enrollments');

        return view('pages.admin.guru.show', compact('guru'));
    }

    public function edit(Teacher $guru): View
    {
        $guru->load('user');
        $users = User::where('role', 'guru')
            ->where(function ($q) use ($guru) {
                $q->whereDoesntHave('teacherProfile')
                    ->orWhere('id', $guru->user_id);
            })
            ->get();

        return view('pages.admin.guru.edit', compact('guru', 'users'));
    }

    public function update(Request $request, Teacher $guru): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'title' => ['required', 'string', 'max:100'],
            'specialty' => ['required', 'string', 'max:100'],
            'university' => ['required', 'string', 'max:150'],
            'bio' => ['required', 'string'],
            'rating' => ['required', 'numeric', 'min:1', 'max:5'],
            'experience_years' => ['required', 'integer', 'min:1'],
            'is_featured' => ['boolean'],
        ], [
            'name.required' => 'Nama guru wajib diisi.',
            'title.required' => 'Gelar / titel wajib diisi.',
            'specialty.required' => 'Spesialisasi wajib diisi.',
            'university.required' => 'Universitas wajib diisi.',
            'bio.required' => 'Bio wajib diisi.',
        ]);

        $guru->update([
            'name' => $validated['name'],
            'title' => $validated['title'],
            'specialty' => $validated['specialty'],
            'university' => $validated['university'],
            'bio' => $validated['bio'],
            'rating' => $validated['rating'],
            'experience_years' => $validated['experience_years'],
            'is_featured' => $request->boolean('is_featured'),
        ]);

        return redirect()->route('admin.guru.index')
            ->with('success', "Profil guru \"{$guru->name}\" berhasil diperbarui.");
    }

    public function destroy(Teacher $guru): RedirectResponse
    {
        $name = $guru->name;
        $guru->delete();

        return redirect()->route('admin.guru.index')
            ->with('success', "Profil guru \"{$name}\" berhasil dihapus.");
    }
}
