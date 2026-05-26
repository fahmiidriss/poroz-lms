<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Course;
use App\Models\Payment;
use App\Models\Certificate;
use App\Models\Enrollment;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Statistik utama
        $totalUsers        = User::where('role', 'user')->count();
        $totalCourses      = Course::count();
        $totalRevenue      = Payment::where('status', 'success')->sum('amount');
        $totalCertificates = Certificate::count();
        $pendingPayments   = Payment::where('status', 'pending')->count();

        // Transaksi pending terbaru
        $pendingTransactions = Payment::where('status', 'pending')
                                      ->with(['user', 'course'])
                                      ->latest()
                                      ->take(5)
                                      ->get();

        // Kursus terlaris
        $topCourses = Course::orderBy('students_count', 'desc')
                             ->take(5)
                             ->get();

        // Pengguna terbaru
        $latestUsers = User::where('role', 'user')
                            ->latest()
                            ->take(5)
                            ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalCourses',
            'totalRevenue',
            'totalCertificates',
            'pendingPayments',
            'pendingTransactions',
            'topCourses',
            'latestUsers'
        ));
    }
}