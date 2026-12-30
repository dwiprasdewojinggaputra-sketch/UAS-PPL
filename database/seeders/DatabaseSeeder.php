<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Course;
use App\Models\CourseLesson;
use App\Models\Enrollment;
use App\Models\Faq;
use App\Models\Teacher;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Default Users (Admin, Guru, Siswa)
        $admin = User::firstOrCreate(
            ['email' => 'admin@cendekia.ac.id'],
            [
                'name' => 'Administrator Cendekia',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '081234567890',
                'bio' => 'Kepala Pengelola Akademik Dilesin Academy',
            ]
        );

        $guruUser = User::firstOrCreate(
            ['email' => 'guru@cendekia.ac.id'],
            [
                'name' => 'Dr. Hendra Gunawan, M.Pd.',
                'password' => Hash::make('password'),
                'role' => 'guru',
                'phone' => '081234567891',
                'bio' => 'Master Tutor Sains & Matematika Lulusan ITB & UI',
            ]
        );

        $siswaUser = User::firstOrCreate(
            ['email' => 'siswa@cendekia.ac.id'],
            [
                'name' => 'Ahmad Fauzi Rahman',
                'password' => Hash::make('password'),
                'role' => 'siswa',
                'phone' => '081234567892',
                'bio' => 'Siswa Kelas 12 SMA - Calon Mahasiswa Kedokteran 2026',
            ]
        );

        // 2. Categories
        $categoriesData = [
            [
                'name' => 'Events',
                'slug' => 'events',
                'icon' => 'calendar',
                'badge_color' => 'slate',
                'description' => 'Webinar, workshop teknologi, dan event edukasi seru untuk komunitas IT.',
            ],
            [
                'name' => 'Development',
                'slug' => 'development',
                'icon' => 'code-bracket',
                'badge_color' => 'emerald',
                'description' => 'Bootcamp intensif pengembangan web modern, full-stack, dan aplikasi siap kerja.',
            ],
            [
                'name' => 'Programming',
                'slug' => 'programming',
                'icon' => 'cpu-chip',
                'badge_color' => 'indigo',
                'description' => 'Pelatihan bahasa pemrograman profesional dari dasar algoritma hingga enterprise.',
            ],
            [
                'name' => 'Network & Security',
                'slug' => 'network-security',
                'icon' => 'shield-check',
                'badge_color' => 'amber',
                'description' => 'Spesialisasi manajemen basis data, infrastruktur jaringan, dan keamanan sistem.',
            ],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['slug']] = Category::firstOrCreate(['slug' => $cat['slug']], $cat);
        }

        // 3. Teachers
        $teachersData = [
            [
                'user_id' => $guruUser->id,
                'name' => 'Ridho Ismail',
                'title' => 'Senior Software Architect & Database Engineer',
                'specialty' => 'C++, Basis Data & Computational Thinking',
                'university' => 'Institut Teknologi Bandung (ITB)',
                'photo' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=600&q=80',
                'bio' => 'Master Trainer dalam rekayasa perangkat lunak, sistem basis data relasional enterprise, dan pengajar C++ dari pemula hingga mahir.',
                'rating' => 5.00,
                'experience_years' => 10,
                'is_featured' => true,
            ],
            [
                'user_id' => null,
                'name' => 'Immanuel Deo',
                'title' => 'Software Engineer & Game Developer',
                'specialty' => 'Data Visualization & Game Development',
                'university' => 'Universitas Bina Nusantara',
                'photo' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=600&q=80',
                'bio' => 'Software engineer berpengalaman dalam visualisasi data interaktif, Roblox Studio, dan pembimbingan talenta muda IT.',
                'rating' => 4.90,
                'experience_years' => 6,
                'is_featured' => true,
            ],
            [
                'user_id' => null,
                'name' => 'Teguh Rahmat Syahputra',
                'title' => 'Full-Stack Web Developer & Tech Lead',
                'specialty' => 'Modern Web Development & API Architecture',
                'university' => 'Universitas Indonesia (UI)',
                'photo' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=600&q=80',
                'bio' => 'Praktisi industri web development dengan portofolio puluhan aplikasi skala besar. Fokus pada kurikulum berbasis industri.',
                'rating' => 4.95,
                'experience_years' => 8,
                'is_featured' => true,
            ],
            [
                'user_id' => null,
                'name' => 'Maximus Yudha Prasetyo',
                'title' => 'DevOps Engineer & Collaboration Specialist',
                'specialty' => 'Git Workflow, CI/CD & Code Quality',
                'university' => 'Institut Teknologi Sepuluh Nopember (ITS)',
                'photo' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&w=600&q=80',
                'bio' => 'Pakar version control Git, GitHub Actions, dan best practices kerja tim rekayasa perangkat lunak modern.',
                'rating' => 4.90,
                'experience_years' => 7,
                'is_featured' => true,
            ],
            [
                'user_id' => null,
                'name' => 'Aldi Putra',
                'title' => 'Enterprise .NET & C# Specialist',
                'specialty' => 'C# Programming, OOP & .NET Core',
                'university' => 'Universitas Gadjah Mada (UGM)',
                'photo' => 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=600&q=80',
                'bio' => 'Senior C# developer dengan spesialisasi pengembangan backend sistem keuangan dan aplikasi enterprise berbasis Microsoft .NET.',
                'rating' => 4.92,
                'experience_years' => 9,
                'is_featured' => true,
            ],
        ];

        $teachers = [];
        foreach ($teachersData as $tData) {
            $teachers[$tData['name']] = Teacher::firstOrCreate(['name' => $tData['name']], $tData);
        }

        // 4. The 9 Courses matching user specifications
        $coursesData = [
            [
                'category_id' => $categories['events']->id,
                'teacher_id' => $teachers['Immanuel Deo']->id,
                'title' => 'Visualisasi Data: Skill Wajib Anak IT Zaman Sekarang',
                'slug' => 'visualisasi-data-skill-wajib-anak-it-zaman-sekarang',
                'level' => 'Umum',
                'short_description' => 'Pelajari cara menyajikan data kompleks menjadi grafik dan dashboard interaktif yang mudah dipahami stakeholder.',
                'description' => 'Di era data-driven saat ini, kemampuan membuat visualisasi data bukan lagi sekadar nilai tambah, melainkan keahlian krusial bagi setiap praktisi teknologi.',
                'price' => 0,
                'discount_price' => null,
                'rating' => 0.0,
                'duration' => '1 Hari (Webinar)',
                'total_sessions' => 1,
                'thumbnail' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=800&q=80',
                'features' => ['Sesi Live Webinar', 'E-Sertifikat', 'Slide Materi'],
                'objectives' => ['Memahami data storytelling', 'Mampu membuat visualisasi chart'],
                'is_popular' => true,
                'is_published' => true,
                'is_registration_closed' => true,
            ],
            [
                'category_id' => $categories['events']->id,
                'teacher_id' => $teachers['Ridho Ismail']->id,
                'title' => 'Road to Informatika: Belajar C++ dari Nol',
                'slug' => 'road-to-informatika-belajar-c-plus-plus-dari-nol',
                'level' => 'Umum',
                'short_description' => 'Fondasi kuat pemrograman C++, struktur memori, dan penyelesaian masalah algoritma untuk persiapan kuliah informatika.',
                'description' => 'Bahasa C++ adalah pintu gerbang memahami cara kerja komputer dan efisiensi eksekusi program.',
                'price' => 0,
                'discount_price' => null,
                'rating' => 5.0,
                'duration' => '1 Hari (Webinar)',
                'total_sessions' => 1,
                'thumbnail' => 'https://images.unsplash.com/photo-1515879218367-8466d910aaa4?auto=format&fit=crop&w=800&q=80',
                'features' => ['Live Coding C++', 'Source Code', 'E-Certificate'],
                'objectives' => ['Memahami memori dan pointer C++', 'Logika komputasi'],
                'is_popular' => true,
                'is_published' => true,
                'is_registration_closed' => true,
            ],
            [
                'category_id' => $categories['events']->id,
                'teacher_id' => $teachers['Ridho Ismail']->id,
                'title' => 'Belajar Membuat Animasi & Game Sederhana dengan Scratch',
                'slug' => 'belajar-membuat-animasi-game-sederhana-dengan-scratch',
                'level' => 'SD / SMP',
                'short_description' => 'Mengenal dunia coding melalui animasi dan mini-game interaktif menggunakan platform Scratch yang visual dan menyenangkan.',
                'description' => 'Scratch memungkinkan anak dan pemula mempelajari logika coding seperti loop, kondisi logika, dan event-handling.',
                'price' => 0,
                'discount_price' => null,
                'rating' => 0.0,
                'duration' => '1 Hari (Webinar)',
                'total_sessions' => 1,
                'thumbnail' => 'https://images.unsplash.com/photo-1550745165-9bc0b252726f?auto=format&fit=crop&w=800&q=80',
                'features' => ['Praktik Pembuatan Game Scratch', 'Aset Karakter Gratis', 'Sertifikat Digital'],
                'objectives' => ['Algoritma visual blok kode', 'Game interaktif pertama'],
                'is_popular' => true,
                'is_published' => true,
                'is_registration_closed' => true,
            ],
            [
                'category_id' => $categories['events']->id,
                'teacher_id' => $teachers['Immanuel Deo']->id,
                'title' => 'Belajar Bikin Game Roblox dari Nol',
                'slug' => 'belajar-bikin-game-roblox-dari-nol',
                'level' => 'Umum',
                'short_description' => 'Membangun dunia 3D impian dan mekanika gameplay menggunakan Roblox Studio serta dasar skrip bahasa Lua.',
                'description' => 'Roblox Studio dan pembuatan game 3D dengan skrip bahasa Lua.',
                'price' => 0,
                'discount_price' => null,
                'rating' => 0.0,
                'duration' => '1 Hari (Webinar)',
                'total_sessions' => 1,
                'thumbnail' => 'https://images.unsplash.com/photo-1612287233215-56d11a2f440a?auto=format&fit=crop&w=800&q=80',
                'features' => ['Roblox Studio Guide', 'Dasar Skrip Lua', 'Sertifikat'],
                'objectives' => ['Tools Roblox Studio', 'Skrip interaksi Lua'],
                'is_popular' => true,
                'is_published' => true,
                'is_registration_closed' => true,
            ],
            [
                'category_id' => $categories['development']->id,
                'teacher_id' => $teachers['Teguh Rahmat Syahputra']->id,
                'title' => 'Bootcamp Web Dev',
                'slug' => 'bootcamp-web-dev',
                'level' => 'Umum',
                'short_description' => 'Bootcamp intensif pengembangan web dari HTML, CSS, JavaScript modern hingga backend full-stack siap kerja.',
                'description' => 'Bootcamp Web Dev adalah program komprehensif 3 bulan yang melatih Anda menjadi Full-Stack Web Developer profesional.',
                'price' => 1000000,
                'discount_price' => null,
                'rating' => 0.0,
                'duration' => '3 Bulan (24 Sesi)',
                'total_sessions' => 24,
                'thumbnail' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=800&q=80',
                'features' => ['24 Sesi Live Intensive Coding', 'Portofolio GitHub', 'Sertifikat Kompetensi'],
                'objectives' => ['Full-Stack Web Dev', 'REST API & Database', 'Portfolio Deployment'],
                'is_popular' => true,
                'is_published' => true,
                'is_registration_closed' => false,
            ],
            [
                'category_id' => $categories['events']->id,
                'teacher_id' => $teachers['Ridho Ismail']->id,
                'title' => 'Belajar Pola Pikir Programmer dari Nol',
                'slug' => 'belajar-pola-pikir-programmer-dari-nol',
                'level' => 'Umum',
                'short_description' => 'Mengasah computational thinking, pemecahan masalah logis, dan dekomposisi persoalan rumit menjadi instruksi terstruktur.',
                'description' => 'Computational thinking dan pola pikir problem-solving pemrograman.',
                'price' => 0,
                'discount_price' => null,
                'rating' => 0.0,
                'duration' => '1 Hari (Webinar)',
                'total_sessions' => 1,
                'thumbnail' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=800&q=80',
                'features' => ['Studi Kasus Nyata', 'Latihan Algoritma', 'Sertifikat'],
                'objectives' => ['Pola pikir komputasional', 'Pseudocode efisien'],
                'is_popular' => true,
                'is_published' => true,
                'is_registration_closed' => true,
            ],
            [
                'category_id' => $categories['events']->id,
                'teacher_id' => $teachers['Maximus Yudha Prasetyo']->id,
                'title' => 'Git Flow Basic: Cara Kolaborasi Coding Tanpa Ribet',
                'slug' => 'git-flow-basic-cara-kolaborasi-coding-tanpa-ribet',
                'level' => 'Umum',
                'short_description' => 'Kuasai Git branching, commit convention, pull request, dan teknik mengatasi merge conflict dalam kerja tim.',
                'description' => 'Workshop Git Flow standar industri untuk kolaborasi tim software engineer.',
                'price' => 0,
                'discount_price' => null,
                'rating' => 0.0,
                'duration' => '1 Hari (Webinar)',
                'total_sessions' => 1,
                'thumbnail' => 'https://images.unsplash.com/photo-1618401471353-b98aedd04e11?auto=format&fit=crop&w=800&q=80',
                'features' => ['Simulasi Git Bersama', 'Cheat Sheet Git', 'Sertifikat'],
                'objectives' => ['Git branching & PR', 'Resolving merge conflict'],
                'is_popular' => true,
                'is_published' => true,
                'is_registration_closed' => true,
            ],
            [
                'category_id' => $categories['programming']->id,
                'teacher_id' => $teachers['Aldi Putra']->id,
                'title' => 'Bootcamp Class Csharp',
                'slug' => 'bootcamp-class-csharp',
                'level' => 'Umum',
                'short_description' => 'Kuasai pemrograman C# .NET modern, konsep Object-Oriented Programming (OOP), dan pembuatan aplikasi enterprise.',
                'description' => 'Pemrograman C# .NET enterprise dari OOP, LINQ hingga ASP.NET Core.',
                'price' => 1000000,
                'discount_price' => null,
                'rating' => 0.0,
                'duration' => '3 Bulan (24 Sesi)',
                'total_sessions' => 24,
                'thumbnail' => 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=800&q=80',
                'features' => ['24 Sesi Intensif C#', 'Proyek ASP.NET Core', 'Sertifikat Kompetensi'],
                'objectives' => ['OOP & Clean Code C#', 'Web API Enterprise'],
                'is_popular' => true,
                'is_published' => true,
                'is_registration_closed' => false,
            ],
            [
                'category_id' => $categories['network-security']->id,
                'teacher_id' => $teachers['Ridho Ismail']->id,
                'title' => 'Bootcamp Basis Data',
                'slug' => 'bootcamp-basis-data',
                'level' => 'Umum',
                'short_description' => 'Perancangan ERD, normalisasi relasional, query SQL lanjutan, transaksi ACID, dan administrasi database performa tinggi.',
                'description' => 'Desain arsitektur database relasional profesional, query SQL kompleks, dan optimasi query.',
                'price' => 1000000,
                'discount_price' => null,
                'rating' => 0.0,
                'duration' => '3 Bulan (24 Sesi)',
                'total_sessions' => 24,
                'thumbnail' => 'https://images.unsplash.com/photo-1544383835-bda2bc66a55d?auto=format&fit=crop&w=800&q=80',
                'features' => ['24 Sesi Live Praktikum SQL', 'Desain Skema Database', 'Sertifikat Keahlian'],
                'objectives' => ['Normalisasi database 3NF', 'Optimasi indexing & query'],
                'is_popular' => true,
                'is_published' => true,
                'is_registration_closed' => false,
            ],
        ];

        foreach ($coursesData as $cData) {
            $course = Course::create($cData);

            $lessonsData = [
                ['section_name' => 'Bagian 1: Fondasi', 'title' => 'Pengenalan & Persiapan Tools', 'duration' => '60 Menit', 'order_index' => 1, 'is_preview' => true],
                ['section_name' => 'Bagian 1: Fondasi', 'title' => 'Konsep Inti & Pemahaman Teori', 'duration' => '90 Menit', 'order_index' => 2, 'is_preview' => false],
                ['section_name' => 'Bagian 2: Praktik', 'title' => 'Hands-on Coding & Studi Kasus', 'duration' => '90 Menit', 'order_index' => 3, 'is_preview' => false],
                ['section_name' => 'Bagian 2: Praktik', 'title' => 'Penyelesaian Masalah Lanjutan', 'duration' => '100 Menit', 'order_index' => 4, 'is_preview' => false],
                ['section_name' => 'Bagian 3: Evaluasi', 'title' => 'Pengerjaan Proyek Mandiri', 'duration' => '120 Menit', 'order_index' => 5, 'is_preview' => false],
                ['section_name' => 'Bagian 3: Evaluasi', 'title' => 'Review Kode & Langkah Selanjutnya', 'duration' => '90 Menit', 'order_index' => 6, 'is_preview' => false],
            ];

            foreach ($lessonsData as $lData) {
                $lData['course_id'] = $course->id;
                CourseLesson::create($lData);
            }
        }

        // 5. Enrollments (Seed sample enrollment for demo student)
        $firstCourse = Course::first();
        if ($firstCourse) {
            Enrollment::create([
                'user_id' => $siswaUser->id,
                'course_id' => $firstCourse->id,
                'status' => 'active',
                'notes' => 'Pendaftaran program intensif paket lengkap',
            ]);
        }

        // 6. Articles / News
        $articlesData = [
            [
                'title' => 'Panduan Resmi Seleksi SNBT 2026: Strategi Memilih Jurusan dan Kampus Impian',
                'slug' => 'panduan-resmi-seleksi-snbt-2026-strategi-memilih-jurusan',
                'category' => 'Info PTN',
                'thumbnail' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=800&q=80',
                'excerpt' => 'Pelajari sistem pembobotan nilai UTBK terkini dan tips menyusun portofolio serta strategi rasionalisasi nilai tryout agar peluang diterima di PTN favorit semakin besar.',
                'content' => 'Persiapan menghadapi Seleksi Nasional Berdasarkan Tes (SNBT) memerlukan perhitungan matang, bukan sekadar belajar keras tanpa arah. Banyak siswa dengan nilai tryout tinggi gagal karena salah menentukan urutan pilihan jurusan. Di artikel ini, tim akademik Dilesin Academy merangkum 5 langkah strategis untuk memaksimalkan peluang Anda: 1) Pahami persebaran bobot subtes sesuai rumpun keilmuan, 2) Gunakan sistem penilaian IRT sebagai tolok ukur reliabel, 3) Realistis terhadap daya tampung dan peminat tahun sebelumnya, 4) Siapkan rencana cadangan (Plan B dan Plan C), serta 5) Jaga kestabilan fokus fisik dan mental menjelang hari ujian.',
                'author_name' => 'Tim Akademik Cendekia',
                'reading_time' => '6 menit baca',
                'views' => 1420,
                'published_at' => now()->subDays(2),
            ],
            [
                'title' => '7 Trik Menguasai Penalaran Matematika UTBK Tanpa Menghafal Ratusan Rumus',
                'slug' => '7-trik-menguasai-penalaran-matematika-utbk',
                'category' => 'Tips Belajar',
                'thumbnail' => 'https://images.unsplash.com/photo-1635070041078-e363dbe005cb?auto=format&fit=crop&w=800&q=80',
                'excerpt' => 'Sering merasa kehabisan waktu saat mengerjakan soal matematika? Simak teknik logika eliminasi dan pendekatan visual yang diajarkan oleh Dr. Hendra Gunawan.',
                'content' => 'Soal penalaran matematika dalam UTBK masa kini tidak lagi berorientasi pada hafalan rumus mekanis, melainkan pada pemahaman konsep kontekstual dan kemampuan berpikir analitis. Kunci utamanya adalah memahami arti fisis dari setiap persamaan yang diberikan. Pertama, biasakan membuat sketsa atau representasi diagramatis dari soal cerita. Kedua, perhatikan batas-batas nilai ekstrem untuk mengeliminasi setidaknya dua pilihan jawaban yang mustahil secara nalar. Ketiga, latih kemampuan berhitung aproksimasi cepat tanpa kalkulator.',
                'author_name' => 'Dr. Hendra Gunawan, M.Pd.',
                'reading_time' => '5 menit baca',
                'views' => 980,
                'published_at' => now()->subDays(5),
            ],
            [
                'title' => 'Dilesin Academy Gelar Tryout Akbar Nasional Gratis Berhadiah Beasiswa Penuh',
                'slug' => 'cendekia-academy-gelar-tryout-akbar-nasional-gratis',
                'category' => 'Pengumuman',
                'thumbnail' => 'https://images.unsplash.com/photo-1517486808906-6ca8b3f04846?auto=format&fit=crop&w=800&q=80',
                'excerpt' => 'Ayo uji kesiapanmu bersama lebih dari 25.000 pelajar dari seluruh penjuru Indonesia. Raih sertifikat resmi IRT dan total beasiswa bimbingan senilai puluhan juta rupiah.',
                'content' => 'Sebagai wujud komitmen pemerataan akses pendidikan berkualitas, Dilesin Academy kembali membuka pendaftaran Tryout Akbar Nasional UTBK & Kedinasan 2026. Event ini diadakan serentak secara daring dengan infrastruktur server mutakhir yang mampu mengakomodasi puluhan ribu peserta secara real-time. Peserta akan langsung mendapatkan hasil pembahasan lengkap, grafik persebaran kemampuan per subtes, serta perankingan nasional secara instan.',
                'author_name' => 'Humas Dilesin Academy',
                'reading_time' => '4 menit baca',
                'views' => 2340,
                'published_at' => now()->subDays(7),
            ],
            [
                'title' => 'Mengapa Metode Belajar Berkelompok Aktif Jauh Lebih Efektif Dibanding Pasif?',
                'slug' => 'mengapa-metode-belajar-berkelompok-aktif-jauh-lebih-efektif',
                'category' => 'Edukasi',
                'thumbnail' => 'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=800&q=80',
                'excerpt' => 'Riset membuktikan metode peer-teaching meningkatkan retensi memori materi hingga 90%. Ketahui cara mengoptimalkannya.',
                'content' => 'Berdasarkan piramida pembelajaran yang dikembangkan oleh National Training Laboratories, membaca atau mendengar ceramah pasif hanya menghasilkan daya serap memori sebesar 10% hingga 20%. Namun, saat seorang siswa menjelaskan materi kepada rekannya (metode pengajaran sebaya / peer learning), tingkat retensi melonjak drastis hingga 90%. Itulah mengapa di Dilesin Academy, setiap sesi live class selalu diimbangi dengan ruang diskusi interaktif dan pemecahan kasus kelompok.',
                'author_name' => 'Anisa Maharani, S.Pd., M.Hum.',
                'reading_time' => '5 menit baca',
                'views' => 750,
                'published_at' => now()->subDays(12),
            ],
        ];

        foreach ($articlesData as $aData) {
            Article::create($aData);
        }

        // 7. Testimonials
        $testimonialsData = [
            [
                'name' => 'Fahri Ramadhan',
                'achievement' => 'Junior Frontend Engineer di Unicorn Tech',
                'school_origin' => 'Alumni Bootcamp Web Dev',
                'quote' => 'Kurikulum di Dilesin Academy benar-benar berbasis standar industri. Saya belajar cara coding yang bersih, arsitektur REST API, dan akhirnya sukses dapat kerja pertama sebagai frontend dev dalam 3 bulan setelah lulus!',
                'rating' => 5,
                'photo' => 'https://images.unsplash.com/photo-1539571696357-5a69c17a67c6?auto=format&fit=crop&w=400&q=80',
            ],
            [
                'name' => 'Annisa Larasati',
                'achievement' => 'Software Developer Intern di Fintech Nasional',
                'school_origin' => 'Alumni Road to C++ & Basis Data',
                'quote' => 'Materi C++ dan Basis Data dijelaskan sangat konseptual oleh Kak Ridho Ismail. Yang awalnya takut lihat kode rumit dan query SQL panjang, sekarang jadi percaya diri selesaikan tes coding teknikal!',
                'rating' => 5,
                'photo' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=400&q=80',
            ],
            [
                'name' => 'Daffa Danendra',
                'achievement' => 'Backend .NET Developer di Software House',
                'school_origin' => 'Alumni Bootcamp C# & Git Flow',
                'quote' => 'Sesi Git Flow dan kolaborasi tim benar-benar menyelamatkan saya saat mulai masuk dunia kerja nyata. Tidak ada lagi panik merge conflict. Code review dari mentor sangat detail dan membangun!',
                'rating' => 5,
                'photo' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=400&q=80',
            ],
            [
                'name' => 'Rina Wulandari (Orang Tua)',
                'achievement' => 'Juara 1 Lomba Kreasi Game Roblox Muda',
                'school_origin' => 'Orang Tua Siswa Kelas Game Roblox & Scratch',
                'quote' => 'Anak saya yang tadinya cuma suka main game, sekarang diajarin Kak Immanuel Deo cara bikin game sendiri di Roblox dan Scratch! Logika berpikirnya berkembang pesat dan sangat antusias tiap jadwal kelas.',
                'rating' => 5,
                'photo' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=400&q=80',
            ],
        ];

        foreach ($testimonialsData as $tst) {
            Testimonial::create($tst);
        }

        // 8. FAQs
        $faqsData = [
            [
                'question' => 'Apakah pemula tanpa latar belakang IT bisa mengikuti kursus di Dilesin Academy?',
                'answer' => 'Tentu saja! Sebagian besar kelas kami dirancang khusus agar ramah bagi pemula dari latar belakang apa pun. Materi dimulai dari fondasi logika algoritma, pengenalan tools development, hingga praktik bertahap membuat proyek nyata.',
                'category' => 'Pemula',
                'order_index' => 1,
            ],
            [
                'question' => 'Bagaimana metode belajar di Dilesin Academy?',
                'answer' => 'Kami menggunakan pendekatan Project-Based Learning (belajar sambil membuat aplikasi nyata). Anda akan mengikuti sesi Live Coding interaktif via Zoom Pro, mengerjakan studi kasus riil industri, dan mendapatkan sesi Code Review 1-on-1 dari mentor.',
                'category' => 'Metode Belajar',
                'order_index' => 2,
            ],
            [
                'question' => 'Apakah peserta mendapatkan portofolio nyata setelah selesai kelas?',
                'answer' => 'Pasti! Setiap siswa diwajibkan menyelesaikan proyek portofolio akhir (seperti website full-stack, game 3D, database enterprise, atau aplikasi desktop) yang siap diunggah ke GitHub dan dilampirkan pada resume/LinkedIn.',
                'category' => 'Portofolio',
                'order_index' => 3,
            ],
            [
                'question' => 'Bagaimana jika saya berhalangan hadir saat sesi Live berlangsung?',
                'answer' => 'Tidak perlu khawatir. Setiap sesi Live Class direkam dalam kualitas Full HD dan otomatis diunggah ke dashboard belajar Anda beserta slide materi, modul PDF, dan repository source code lengkap tanpa batasan masa berlaku.',
                'category' => 'Rekaman Kelas',
                'order_index' => 4,
            ],
            [
                'question' => 'Apakah peserta mendapatkan sertifikat setelah menyelesaikan kelas?',
                'answer' => 'Ya, seluruh peserta yang telah menuntaskan kurikulum dan menyerahkan tugas proyek akhir akan memperoleh e-Sertifikat Resmi berstandar industri dengan nomor verifikasi digital yang dapat dicek keabsahannya.',
                'category' => 'Sertifikat',
                'order_index' => 5,
            ],
            [
                'question' => 'Metode pembayaran apa saja yang didukung?',
                'answer' => 'Kami mendukung pembayaran otomatis melalui Transfer Virtual Account (BCA, Mandiri, BRI, BNI), QRIS instan dari semua e-wallet (GoPay, OVO, Dana, ShopeePay), serta kartu debit dan kredit.',
                'category' => 'Pembayaran',
                'order_index' => 6,
            ],
        ];

        foreach ($faqsData as $faq) {
            Faq::create($faq);
        }

        // 9. Initial Sample Contact Message
        ContactMessage::create([
            'name' => 'Budi Santoso',
            'email' => 'budi.santoso@gmail.com',
            'phone' => '081298765432',
            'subject' => 'Konsultasi Bootcamp Web Dev 2026',
            'message' => 'Halo Admin Dilesin Academy, saya ingin berkonsultasi mengenai kurikulum Bootcamp Web Dev untuk pemula yang belum pernah belajar coding sebelumnya.',
            'is_read' => false,
        ]);
    }
}
