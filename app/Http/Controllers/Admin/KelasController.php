<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use App\Models\Teacher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class KelasController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->input('search');
        $category = $request->input('category');

        $courses = Course::with(['category', 'teacher'])
            ->when($search, fn ($q) => $q->where('title', 'like', "%{$search}%"))
            ->when($category, fn ($q) => $q->where('category_id', $category))
            ->withCount('enrollments')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = Category::all();
        $totalCourses = Course::count();

        return view('pages.admin.kelas.index', compact('courses', 'categories', 'search', 'category', 'totalCourses'));
    }

    public function create(): View
    {
        $categories = Category::all();
        $teachers = Teacher::all();

        return view('pages.admin.kelas.create', compact('categories', 'teachers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'exists:categories,id'],
            'teacher_id' => ['required', 'exists:teachers,id'],
            'level' => ['required', 'string'],
            'short_description' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'price' => ['required', 'integer', 'min:0'],
            'discount_price' => ['nullable', 'integer', 'min:0'],
            'duration' => ['required', 'string', 'max:50'],
            'total_sessions' => ['required', 'integer', 'min:1'],
            'is_popular' => ['boolean'],
            'is_published' => ['boolean'],
        ], [
            'title.required' => 'Judul kelas wajib diisi.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'teacher_id.required' => 'Guru/Tutor wajib dipilih.',
            'level.required' => 'Jenjang wajib dipilih.',
            'short_description.required' => 'Deskripsi singkat wajib diisi.',
            'description.required' => 'Deskripsi lengkap wajib diisi.',
            'price.required' => 'Harga wajib diisi.',
        ]);

        $slug = Str::slug($validated['title']);
        $originalSlug = $slug;
        $count = 1;
        while (Course::where('slug', $slug)->exists()) {
            $slug = $originalSlug.'-'.$count++;
        }

        Course::create([
            'title' => $validated['title'],
            'slug' => $slug,
            'category_id' => $validated['category_id'],
            'teacher_id' => $validated['teacher_id'],
            'level' => $validated['level'],
            'short_description' => $validated['short_description'],
            'description' => $validated['description'],
            'price' => $validated['price'],
            'discount_price' => $validated['discount_price'] ?? null,
            'duration' => $validated['duration'],
            'total_sessions' => $validated['total_sessions'],
            'is_popular' => $request->boolean('is_popular'),
            'is_published' => $request->boolean('is_published', true),
        ]);

        return redirect()->route('admin.kelas.index')
            ->with('success', "Program kelas \"{$validated['title']}\" berhasil ditambahkan.");
    }

    public function show(Course $kela): View
    {
        $kela->load(['category', 'teacher', 'lessons', 'enrollments.user']);

        return view('pages.admin.kelas.show', compact('kela'));
    }

    public function edit(Course $kela): View
    {
        $categories = Category::all();
        $teachers = Teacher::all();

        return view('pages.admin.kelas.edit', compact('kela', 'categories', 'teachers'));
    }

    public function update(Request $request, Course $kela): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'exists:categories,id'],
            'teacher_id' => ['required', 'exists:teachers,id'],
            'level' => ['required', 'string'],
            'short_description' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'price' => ['required', 'integer', 'min:0'],
            'discount_price' => ['nullable', 'integer', 'min:0'],
            'duration' => ['required', 'string', 'max:50'],
            'total_sessions' => ['required', 'integer', 'min:1'],
            'is_popular' => ['boolean'],
            'is_published' => ['boolean'],
        ], [
            'title.required' => 'Judul kelas wajib diisi.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'teacher_id.required' => 'Guru/Tutor wajib dipilih.',
            'level.required' => 'Jenjang wajib dipilih.',
        ]);

        // Regenerate slug only if title changed
        if ($kela->title !== $validated['title']) {
            $slug = Str::slug($validated['title']);
            $originalSlug = $slug;
            $count = 1;
            while (Course::where('slug', $slug)->where('id', '!=', $kela->id)->exists()) {
                $slug = $originalSlug.'-'.$count++;
            }
            $validated['slug'] = $slug;
        }

        $kela->update([
            'title' => $validated['title'],
            'slug' => $validated['slug'] ?? $kela->slug,
            'category_id' => $validated['category_id'],
            'teacher_id' => $validated['teacher_id'],
            'level' => $validated['level'],
            'short_description' => $validated['short_description'],
            'description' => $validated['description'],
            'price' => $validated['price'],
            'discount_price' => $validated['discount_price'] ?? null,
            'duration' => $validated['duration'],
            'total_sessions' => $validated['total_sessions'],
            'is_popular' => $request->boolean('is_popular'),
            'is_published' => $request->boolean('is_published'),
        ]);

        return redirect()->route('admin.kelas.index')
            ->with('success', "Program kelas \"{$kela->title}\" berhasil diperbarui.");
    }

    public function destroy(Course $kela): RedirectResponse
    {
        $title = $kela->title;
        $kela->lessons()->delete();
        $kela->enrollments()->delete();
        $kela->delete();

        return redirect()->route('admin.kelas.index')
            ->with('success', "Program kelas \"{$title}\" berhasil dihapus.");
    }
}
