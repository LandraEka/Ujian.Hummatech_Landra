<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Attendance;
use App\Models\Permission;
use App\Models\User;
use App\Models\SchoolClass;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function studentIndex()
    {
        $student = Auth::user();
        if (!$student->isStudent()) {
            abort(403, 'Akses ditolak. Halaman ini hanya untuk siswa.');
        }

        $today = Carbon::today()->toDateString();

        // 1. Check today's attendance
        $todayAttendance = Attendance::where('student_id', $student->id)
            ->where('date', $today)
            ->first();

        // 2. Check today's permission request
        $todayPermission = Permission::where('student_id', $student->id)
            ->where('date', $today)
            ->first();

        // 3. Recap stats
        $recap = [
            'present' => Attendance::where('student_id', $student->id)->where('status', 'present')->count(),
            'late' => Attendance::where('student_id', $student->id)->where('status', 'late')->count(),
            'sick' => Permission::where('student_id', $student->id)->where('type', 'sick')->where('status', 'approved')->count(),
            'leave' => Permission::where('student_id', $student->id)->where('type', 'leave')->where('status', 'approved')->count(),
            'absent' => Attendance::where('student_id', $student->id)->where('status', 'absent')->count(),
        ];

        // 4. Combined history (attendance & approved permissions)
        $attendances = Attendance::where('student_id', $student->id)
            ->orderBy('date', 'desc')
            ->take(10)
            ->get()
            ->map(function ($item) {
                return [
                    'date' => $item->date,
                    'time' => $item->time_in,
                    'type' => 'Kehadiran',
                    'status' => $item->status, // present, late, absent
                    'notes' => $item->notes,
                ];
            });

        $permissions = Permission::where('student_id', $student->id)
            ->where('status', 'approved')
            ->orderBy('date', 'desc')
            ->take(10)
            ->get()
            ->map(function ($item) {
                return [
                    'date' => $item->date,
                    'time' => '-',
                    'type' => 'Izin (' . ($item->type == 'sick' ? 'Sakit' : 'Izin Lainnya') . ')',
                    'status' => $item->type, // sick, leave
                    'notes' => $item->description,
                ];
            });

        $history = $attendances->concat($permissions)->sortByDesc('date')->take(7)->values();

        return view('student.dashboard', compact('todayAttendance', 'todayPermission', 'recap', 'history'));
    }

    public function teacherIndex()
    {
        $user = Auth::user();
        if (!$user->isTeacher() && !$user->isAdmin()) {
            abort(403, 'Akses ditolak. Halaman ini hanya untuk guru atau admin.');
        }

        $today = Carbon::today()->toDateString();

        // Stats
        $totalStudents = User::where('role', 'student')->count();
        $totalTeachers = User::where('role', 'teacher')->count();
        $totalClasses = SchoolClass::count();

        // Today's stats
        $presentToday = Attendance::where('date', $today)->where('status', 'present')->count();
        $lateToday = Attendance::where('date', $today)->where('status', 'late')->count();
        
        $sickToday = Permission::where('date', $today)
            ->where('type', 'sick')
            ->where('status', 'approved')
            ->count();
            
        $leaveToday = Permission::where('date', $today)
            ->where('type', 'leave')
            ->where('status', 'approved')
            ->count();

        $noShowCount = $totalStudents - ($presentToday + $lateToday + $sickToday + $leaveToday);
        $absentToday = max(0, $noShowCount);

        // Pending permissions
        $pendingPermissions = Permission::with('student.schoolClass')
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();

        // Recent checkins
        $recentCheckins = Attendance::with('student.schoolClass')
            ->where('date', $today)
            ->orderBy('time_in', 'desc')
            ->take(5)
            ->get();

        return view('teacher.dashboard', compact(
            'totalStudents',
            'totalTeachers',
            'totalClasses',
            'presentToday',
            'lateToday',
            'sickToday',
            'leaveToday',
            'absentToday',
            'pendingPermissions',
            'recentCheckins'
        ));
    }
}
