<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(): View
    {
        return view('pages.courses.index');
    }

    public function show(string $slug): View
    {
        $course = Course::with(['category', 'teacher', 'lessons'])
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $relatedCourses = Course::with(['category', 'teacher'])
            ->where('category_id', $course->category_id)
            ->where('id', '!=', $course->id)
            ->where('is_published', true)
            ->take(3)
            ->get();

        $isEnrolled = false;
        if (Auth::check()) {
            $isEnrolled = Enrollment::where('user_id', Auth::id())
                ->where('course_id', $course->id)
                ->exists();
        }

        return view('pages.courses.show', compact('course', 'relatedCourses', 'isEnrolled'));
    }

    public function enroll(Request $request, string $slug): RedirectResponse
    {
        $course = Course::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        if (!Auth::check()) {
            return redirect()->route('login')->with('info', 'Silakan masuk atau daftar akun terlebih dahulu untuk bergabung ke program bimbingan belajar ini.');
        }

        $user = Auth::user();

        $existing = Enrollment::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->first();

        if ($existing) {
            return redirect()->route('dashboard')->with('info', 'Anda sudah terdaftar pada program bimbingan ini. Silakan mulai belajar!');
        }

        Enrollment::create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'status' => 'active',
            'notes' => 'Pendaftaran online melalui website Cendekia Academy',
        ]);

        return redirect()->route('dashboard')->with('success', 'Selamat! Pendaftaran program "' . $course->title . '" berhasil. Kelas Anda kini telah aktif di dashboard.');
    }
}
