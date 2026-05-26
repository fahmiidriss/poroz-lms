<?php
namespace App\Http\Controllers;

use App\Models\Course;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil 6 kursus terpublish untuk ditampilkan di landing page
        $courses = Course::where('is_published', true)
                         ->latest()
                         ->take(6)
                         ->get();

        return view('home.index', compact('courses'));
    }
}