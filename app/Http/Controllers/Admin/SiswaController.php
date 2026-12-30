<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class SiswaController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->input('search');

        $siswa = User::where('role', 'siswa')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->withCount('enrollments')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalSiswa = User::where('role', 'siswa')->count();
        $totalEnrollments = Enrollment::count();

        return view('pages.admin.siswa.index', compact('siswa', 'search', 'totalSiswa', 'totalEnrollments'));
    }

    public function create(): View
    {
        return view('pages.admin.siswa.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:100', 'unique:users'],
            'phone' => ['nullable', 'string', 'max:20'],
            'bio' => ['nullable', 'string', 'max:500'],
            'password' => ['required', 'confirmed', Password::min(6)],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'bio' => $validated['bio'] ?? null,
            'role' => 'siswa',
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('admin.siswa.index')
            ->with('success', "Akun siswa \"{$validated['name']}\" berhasil ditambahkan.");
    }

    public function show(User $siswa): View
    {
        $siswa->load('enrollments.course.category', 'enrollments.course.teacher');

        return view('pages.admin.siswa.show', compact('siswa'));
    }

    public function edit(User $siswa): View
    {
        return view('pages.admin.siswa.edit', compact('siswa'));
    }

    public function update(Request $request, User $siswa): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:100', 'unique:users,email,'.$siswa->id],
            'phone' => ['nullable', 'string', 'max:20'],
            'bio' => ['nullable', 'string', 'max:500'],
            'password' => ['nullable', 'confirmed', Password::min(6)],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email ini sudah digunakan akun lain.',
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'bio' => $validated['bio'] ?? null,
        ];

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $siswa->update($data);

        return redirect()->route('admin.siswa.index')
            ->with('success', "Data siswa \"{$siswa->name}\" berhasil diperbarui.");
    }

    public function destroy(User $siswa): RedirectResponse
    {
        $name = $siswa->name;
        $siswa->enrollments()->delete();
        $siswa->delete();

        return redirect()->route('admin.siswa.index')
            ->with('success', "Akun siswa \"{$name}\" berhasil dihapus.");
    }
}
