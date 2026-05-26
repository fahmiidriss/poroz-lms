<?php
// ═══════════════════════════════════════════════════════
// app/Http/Controllers/Admin/AdminUserController.php
// ═══════════════════════════════════════════════════════
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'user')
                     ->withCount(['enrollments', 'certificates']);

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%'.$request->search.'%')
                  ->orWhere('email', 'like', '%'.$request->search.'%');
            });
        }

        if ($request->status === 'active') {
            $query->has('enrollments');
        } elseif ($request->status === 'inactive') {
            $query->doesntHave('enrollments');
        }

        $users = $query->latest()->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    public function show(User $user)
    {
        $enrollments  = Enrollment::where('user_id', $user->id)->with('course')->latest()->get();
        $payments     = $user->payments()->with('course')->latest()->get();
        $certificates = $user->certificates()->with('course')->latest()->get();

        return view('admin.users.show', compact('user', 'enrollments', 'payments', 'certificates'));
    }
}