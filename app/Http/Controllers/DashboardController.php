<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        return match ($user->role) {
            'admin' => $this->adminDashboard($user),
            'guru' => $this->guruDashboard($user),
            default => $this->siswaDashboard($user),
        };
    }

    protected function siswaDashboard(User $user): View
    {
        $enrollments = Enrollment::with(['course.category', 'course.teacher'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $recommendedCourses = Course::with(['category', 'teacher'])
            ->where('is_published', true)
            ->whereNotIn('id', $enrollments->pluck('course_id'))
            ->take(3)
            ->get();

        return view('pages.dashboard.siswa', compact('user', 'enrollments', 'recommendedCourses'));
    }

    protected function guruDashboard(User $user): View
    {
        $teacher = Teacher::where('user_id', $user->id)->first();
        $courses = $teacher 
            ? Course::with(['category', 'lessons'])->where('teacher_id', $teacher->id)->get()
            : Course::with(['category', 'lessons'])->take(4)->get();

        $totalStudents = Enrollment::whereIn('course_id', $courses->pluck('id'))->count();

        return view('pages.dashboard.guru', compact('user', 'teacher', 'courses', 'totalStudents'));
    }

    protected function adminDashboard(User $user): View
    {
        $stats = [
            'total_users' => User::count(),
            'total_students' => User::where('role', 'siswa')->count(),
            'total_teachers' => Teacher::count(),
            'total_courses' => Course::count(),
            'total_enrollments' => Enrollment::count(),
            'unread_messages' => ContactMessage::where('is_read', false)->count(),
        ];

        $recentEnrollments = Enrollment::with(['user', 'course'])
            ->latest()
            ->take(6)
            ->get();

        $recentMessages = ContactMessage::latest()->take(5)->get();

        return view('pages.dashboard.admin', compact('user', 'stats', 'recentEnrollments', 'recentMessages'));
    }
}
