<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function index(): View
    {
        $teachers = Teacher::orderByDesc('is_featured')->get();

        $values = [
            [
                'title' => 'Project-Based Learning',
                'description' => 'Kami percaya belajar coding paling efektif lewat pembuatan aplikasi nyata, memahami arsitektur kode bersih, dan memecahkan problem industri.',
                'icon' => 'code-bracket',
            ],
            [
                'title' => 'Mentor Praktisi Software Engineer',
                'description' => 'Didampingi langsung oleh software engineer dan tech lead aktif yang berpengalaman menangani sistem skala produksi dan teknologi terkini.',
                'icon' => 'user-group',
            ],
            [
                'title' => '1-on-1 Code Review & Mentoring',
                'description' => 'Setiap baris kode dan arsitektur proyek Anda ditinjau langsung oleh mentor untuk memastikan kualitas standar industri.',
                'icon' => 'cpu-chip',
            ],
            [
                'title' => 'Kesiapan Karier & Komunitas 24/7',
                'description' => 'Dukungan persiapan technical coding interview, optimasi profil GitHub profesional, serta jejaring komunitas developer muda yang suportif.',
                'icon' => 'sparkles',
            ],
        ];

        return view('pages.about', compact('teachers', 'values'));
    }
}
