<?php
namespace Database\Seeders;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Exam;
use App\Models\Question;
use App\Models\User;
use App\Models\Enrollment;
use App\Models\Payment;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        // ── DATA KURSUS ────────────────────────────────────
        $coursesData = [
            [
                'title'           => 'Python untuk Data Science & Machine Learning',
                'description'     => 'Kuasai Python dari dasar hingga mahir, termasuk NumPy, Pandas, Matplotlib, Scikit-learn dan TensorFlow untuk karir Data Science profesional.',
                'category'        => 'Data Science',
                'instructor_name' => 'Dr. Budi Santoso',
                'price'           => 499000,
                'original_price'  => 799000,
                'duration'        => '42 jam',
                'level'           => 'Semua Level',
                'badge'           => 'Best Seller',
                'rating'          => 4.9,
                'students_count'  => 3241,
                'is_published'    => true,
                'lessons' => [
                    ['Pengenalan Python & Setup Environment', 20, true],
                    ['Variabel, Tipe Data & Operator', 25, false],
                    ['Kondisional & Perulangan', 30, false],
                    ['Fungsi & Modul Python', 28, false],
                    ['NumPy Fundamentals', 35, false],
                    ['Pandas untuk Analisis Data', 40, false],
                    ['Data Cleaning & Preprocessing', 38, false],
                    ['Visualisasi dengan Matplotlib', 32, false],
                    ['Machine Learning Intro', 45, false],
                    ['Regression & Classification', 50, false],
                ],
                'questions' => [
                    [
                        'question_text'  => 'Apa fungsi dari library Pandas dalam Python?',
                        'options'        => ['Membuat aplikasi web', 'Manipulasi dan analisis data', 'Desain user interface', 'Hanya untuk machine learning'],
                        'correct_option' => 1,
                    ],
                    [
                        'question_text'  => 'Manakah yang merupakan tipe data di Python?',
                        'options'        => ['Float, Integer, Boolean, String', 'Html, Css, JavaScript', 'Table, Column, Row', 'None of the above'],
                        'correct_option' => 0,
                    ],
                    [
                        'question_text'  => 'Dalam pandas, fungsi apa yang digunakan untuk membaca file CSV?',
                        'options'        => ['pd.read_excel()', 'pd.load_csv()', 'pd.read_csv()', 'pd.open_csv()'],
                        'correct_option' => 2,
                    ],
                    [
                        'question_text'  => 'Library Python mana yang digunakan untuk visualisasi data?',
                        'options'        => ['NumPy', 'Matplotlib', 'TensorFlow', 'Flask'],
                        'correct_option' => 1,
                    ],
                    [
                        'question_text'  => 'Apa yang dimaksud dengan Machine Learning?',
                        'options'        => ['Proses mengajarkan mesin fisik', 'Subset AI yang belajar dari data', 'Bahasa pemrograman baru', 'Sistem operasi untuk robot'],
                        'correct_option' => 1,
                    ],
                ],
            ],
            [
                'title'           => 'UI/UX Design Masterclass dengan Figma',
                'description'     => 'Pelajari prinsip desain UI/UX dari nol, tools Figma profesional, prototyping, dan cara membuat portofolio yang menarik HRD.',
                'category'        => 'Desain',
                'instructor_name' => 'Citra Dewi',
                'price'           => 399000,
                'original_price'  => 599000,
                'duration'        => '35 jam',
                'level'           => 'Pemula',
                'badge'           => 'Terpopuler',
                'rating'          => 4.8,
                'students_count'  => 2187,
                'is_published'    => true,
                'lessons' => [
                    ['Pengenalan UI/UX Design', 18, true],
                    ['Prinsip Desain Visual', 22, false],
                    ['Mengenal Figma dari Nol', 30, false],
                    ['Wireframing & Prototyping', 35, false],
                    ['Design System & Components', 40, false],
                    ['User Research & Testing', 28, false],
                    ['Membuat Portfolio Profesional', 25, false],
                ],
                'questions' => [
                    [
                        'question_text'  => 'Apa perbedaan utama antara UI dan UX?',
                        'options'        => ['Tidak ada perbedaan', 'UI fokus tampilan visual, UX fokus pengalaman pengguna', 'UX hanya untuk mobile', 'UI hanya untuk web'],
                        'correct_option' => 1,
                    ],
                    [
                        'question_text'  => 'Tool apa yang paling populer untuk desain UI/UX saat ini?',
                        'options'        => ['Photoshop', 'Figma', 'Paint', 'Word'],
                        'correct_option' => 1,
                    ],
                    [
                        'question_text'  => 'Apa yang dimaksud dengan wireframe?',
                        'options'        => ['Desain final berwarna', 'Kerangka kasar tampilan antarmuka', 'Kode HTML', 'Animasi UI'],
                        'correct_option' => 1,
                    ],
                    [
                        'question_text'  => 'Prinsip desain mana yang berkaitan dengan konsistensi visual?',
                        'options'        => ['Proximity', 'Alignment', 'Repetition', 'Contrast'],
                        'correct_option' => 2,
                    ],
                    [
                        'question_text'  => 'User testing dilakukan untuk tujuan apa?',
                        'options'        => ['Membuat desain lebih indah', 'Mengetahui apakah produk mudah digunakan pengguna', 'Menambah fitur baru', 'Mempercepat loading'],
                        'correct_option' => 1,
                    ],
                ],
            ],
            [
                'title'           => 'Digital Marketing & Social Media Mastery',
                'description'     => 'Strategi digital marketing terkini mulai dari SEO, Google Ads, Facebook Ads, Instagram Marketing, hingga email marketing untuk bisnis.',
                'category'        => 'Marketing',
                'instructor_name' => 'Eko Prasetya',
                'price'           => 349000,
                'original_price'  => 549000,
                'duration'        => '28 jam',
                'level'           => 'Semua Level',
                'badge'           => 'Hot',
                'rating'          => 4.7,
                'students_count'  => 4562,
                'is_published'    => true,
                'lessons' => [
                    ['Pengenalan Digital Marketing', 15, true],
                    ['SEO On-Page & Off-Page', 35, false],
                    ['Google Ads & SEM', 40, false],
                    ['Facebook & Instagram Ads', 38, false],
                    ['Content Marketing Strategy', 28, false],
                    ['Email Marketing Automation', 25, false],
                    ['Analitik & Laporan Performa', 22, false],
                ],
                'questions' => [
                    [
                        'question_text'  => 'Apa kepanjangan dari SEO?',
                        'options'        => ['Social Engagement Optimization', 'Search Engine Optimization', 'Sales and Earning Online', 'System Execution Order'],
                        'correct_option' => 1,
                    ],
                    [
                        'question_text'  => 'Platform iklan berbayar milik Google disebut?',
                        'options'        => ['Facebook Ads', 'Google Ads', 'TikTok Ads', 'Twitter Ads'],
                        'correct_option' => 1,
                    ],
                    [
                        'question_text'  => 'Metrik apa yang mengukur persentase pengunjung yang meninggalkan halaman tanpa interaksi?',
                        'options'        => ['CTR', 'CPC', 'Bounce Rate', 'Conversion Rate'],
                        'correct_option' => 2,
                    ],
                    [
                        'question_text'  => 'Apa fungsi Google Analytics?',
                        'options'        => ['Membuat iklan', 'Menganalisis traffic dan perilaku pengunjung website', 'Mengedit foto', 'Membuat konten'],
                        'correct_option' => 1,
                    ],
                    [
                        'question_text'  => 'Content marketing bertujuan untuk?',
                        'options'        => ['Menghabiskan budget iklan', 'Menarik dan mempertahankan audiens dengan konten bernilai', 'Hanya meningkatkan followers', 'Mengganti iklan berbayar sepenuhnya'],
                        'correct_option' => 1,
                    ],
                ],
            ],
            [
                'title'           => 'Web Development: React & Node.js Full Stack',
                'description'     => 'Bangun aplikasi web modern dengan React, Node.js, Express, dan MongoDB. Dari landing page hingga full stack application siap deploy.',
                'category'        => 'Pemrograman',
                'instructor_name' => 'Fajri Hidayat',
                'price'           => 599000,
                'original_price'  => 899000,
                'duration'        => '56 jam',
                'level'           => 'Menengah',
                'badge'           => 'New',
                'rating'          => 4.9,
                'students_count'  => 1893,
                'is_published'    => true,
                'lessons' => [
                    ['HTML & CSS Modern', 20, true],
                    ['JavaScript ES6+', 35, false],
                    ['React Fundamentals', 40, false],
                    ['React Hooks & State Management', 45, false],
                    ['Node.js & Express Basics', 38, false],
                    ['REST API Development', 42, false],
                    ['Database dengan MongoDB', 35, false],
                    ['Authentication & Authorization', 30, false],
                    ['Deploy ke Server', 25, false],
                ],
                'questions' => [
                    [
                        'question_text'  => 'React adalah library untuk?',
                        'options'        => ['Backend development', 'Database management', 'Membangun user interface', 'Server configuration'],
                        'correct_option' => 2,
                    ],
                    [
                        'question_text'  => 'Hook apa yang digunakan untuk mengelola state di React?',
                        'options'        => ['useEffect', 'useState', 'useContext', 'useReducer'],
                        'correct_option' => 1,
                    ],
                    [
                        'question_text'  => 'Node.js berjalan di environment?',
                        'options'        => ['Browser', 'Server (luar browser)', 'Database', 'Mobile only'],
                        'correct_option' => 1,
                    ],
                    [
                        'question_text'  => 'REST API menggunakan protokol?',
                        'options'        => ['FTP', 'SMTP', 'HTTP/HTTPS', 'SSH'],
                        'correct_option' => 2,
                    ],
                    [
                        'question_text'  => 'npm adalah singkatan dari?',
                        'options'        => ['Node Package Manager', 'New Programming Method', 'Network Protocol Module', 'None of these'],
                        'correct_option' => 0,
                    ],
                ],
            ],
            [
                'title'           => 'Cybersecurity Fundamentals & Ethical Hacking',
                'description'     => 'Pelajari keamanan jaringan, penetration testing, ethical hacking, dan cara melindungi sistem dari ancaman siber modern.',
                'category'        => 'Pemrograman',
                'instructor_name' => 'Ahmad Zainal',
                'price'           => 549000,
                'original_price'  => 799000,
                'duration'        => '48 jam',
                'level'           => 'Menengah',
                'badge'           => '',
                'rating'          => 4.8,
                'students_count'  => 1456,
                'is_published'    => true,
                'lessons' => [
                    ['Pengantar Keamanan Siber', 20, true],
                    ['Networking Fundamentals', 30, false],
                    ['Linux untuk Security', 35, false],
                    ['Reconnaissance & Scanning', 40, false],
                    ['Vulnerability Assessment', 38, false],
                    ['Penetration Testing Basics', 45, false],
                    ['Web Application Security', 42, false],
                    ['Ethical Hacking Report', 25, false],
                ],
                'questions' => [
                    [
                        'question_text'  => 'Apa yang dimaksud dengan ethical hacking?',
                        'options'        => ['Meretas sistem tanpa izin', 'Pengujian keamanan sistem dengan izin pemilik', 'Mencuri data perusahaan', 'Menyerang server'],
                        'correct_option' => 1,
                    ],
                    [
                        'question_text'  => 'Tool apa yang umum digunakan untuk network scanning?',
                        'options'        => ['Microsoft Word', 'Nmap', 'Photoshop', 'VLC'],
                        'correct_option' => 1,
                    ],
                    [
                        'question_text'  => 'SQL Injection adalah serangan yang menargetkan?',
                        'options'        => ['Jaringan WiFi', 'Database melalui input yang tidak tervalidasi', 'File sistem', 'Hardware komputer'],
                        'correct_option' => 1,
                    ],
                    [
                        'question_text'  => 'Apa kepanjangan dari VPN?',
                        'options'        => ['Virtual Private Network', 'Very Public Network', 'Virtual Protocol Node', 'Verified Personal Network'],
                        'correct_option' => 0,
                    ],
                    [
                        'question_text'  => 'Firewall berfungsi untuk?',
                        'options'        => ['Mempercepat internet', 'Memfilter dan memblokir traffic jaringan yang mencurigakan', 'Menyimpan password', 'Mengenkripsi file'],
                        'correct_option' => 1,
                    ],
                ],
            ],
        ];

        // ── BUAT KURSUS, LESSON, EXAM, SOAL ───────────────
        foreach ($coursesData as $data) {
            $lessonsData   = $data['lessons'];
            $questionsData = $data['questions'];

            // Hapus key yang bukan kolom kursus
            unset($data['lessons'], $data['questions']);

            // Buat kursus
            $course = Course::create($data);

            // Buat lessons
            foreach ($lessonsData as $i => [$title, $duration, $isPreview]) {
                Lesson::create([
                    'course_id'        => $course->id,
                    'title'            => $title,
                    'description'      => 'Materi sesi ke-' . ($i + 1) . ' dari kursus ' . $course->title,
                    'video_path'       => null, // diisi manual oleh admin
                    'pdf_path'         => null,
                    'duration_minutes' => $duration,
                    'order'            => $i + 1,
                    'is_preview'       => $isPreview,
                ]);
            }

            // Buat exam
            $exam = Exam::create([
                'course_id'        => $course->id,
                'title'            => 'Ujian Akhir — ' . $course->title,
                'passing_score'    => 75,
                'duration_minutes' => 30,
                'is_active'        => true,
            ]);

            // Buat soal
            foreach ($questionsData as $i => $qData) {
                Question::create([
                    'exam_id'        => $exam->id,
                    'question_text'  => $qData['question_text'],
                    'options'        => $qData['options'],
                    'correct_option' => $qData['correct_option'],
                    'order'          => $i + 1,
                ]);
            }
        }

        // ── BUAT ENROLLMENT DEMO ──────────────────────────
        // User Andi sudah beli kursus Python & UI/UX
        $andi    = User::where('email', 'user@edupro.id')->first();
        $python  = Course::where('category', 'Data Science')->first();
        $uiux    = Course::where('category', 'Desain')->first();
        $digital = Course::where('category', 'Marketing')->first();

        if ($andi && $python) {
            Enrollment::create([
                'user_id'          => $andi->id,
                'course_id'        => $python->id,
                'enrolled_at'      => now()->subDays(30),
                'progress_percent' => 75,
            ]);
            Payment::create([
                'transaction_id' => 'TRX-DEMO0001',
                'user_id'        => $andi->id,
                'course_id'      => $python->id,
                'amount'         => $python->price,
                'bank_name'      => 'BCA',
                'status'         => 'success',
                'verified_at'    => now()->subDays(30),
            ]);
        }

        if ($andi && $uiux) {
            Enrollment::create([
                'user_id'          => $andi->id,
                'course_id'        => $uiux->id,
                'enrolled_at'      => now()->subDays(15),
                'progress_percent' => 45,
            ]);
            Payment::create([
                'transaction_id' => 'TRX-DEMO0002',
                'user_id'        => $andi->id,
                'course_id'      => $uiux->id,
                'amount'         => $uiux->price,
                'bank_name'      => 'Mandiri',
                'status'         => 'success',
                'verified_at'    => now()->subDays(15),
            ]);
        }

        if ($andi && $digital) {
            Payment::create([
                'transaction_id' => 'TRX-DEMO0003',
                'user_id'        => $andi->id,
                'course_id'      => $digital->id,
                'amount'         => $digital->price,
                'bank_name'      => 'BNI',
                'status'         => 'pending', // belum diverifikasi
            ]);
        }
    }
}