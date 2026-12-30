<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Course;
use App\Models\Faq;
use App\Models\Teacher;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $categories = Category::withCount('courses')->get();
        $popularCourses = Course::with(['category', 'teacher'])
            ->where('is_published', true)
            ->where('is_popular', true)
            ->take(9)
            ->get();

        if ($popularCourses->isEmpty()) {
            $popularCourses = Course::with(['category', 'teacher'])
                ->where('is_published', true)
                ->take(9)
                ->get();
        }

        $teachers = Teacher::where('is_featured', true)
            ->take(5)
            ->get();

        $testimonials = Testimonial::latest()->take(4)->get();
        $faqs = Faq::orderBy('order_index')->take(6)->get();
        $recentArticles = Article::latest('published_at')->take(3)->get();

        $stats = [
            'students_count' => '15.000+',
            'pass_rate' => '98.4%',
            'expert_tutors' => '120+',
            'learning_programs' => '45+',
        ];

        return view('pages.home', compact(
            'categories',
            'popularCourses',
            'teachers',
            'testimonials',
            'faqs',
            'recentArticles',
            'stats'
        ));
    }
}
