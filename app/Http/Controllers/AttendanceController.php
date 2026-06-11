<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Attendance;
use App\Models\Permission;
use App\Models\SchoolClass;
use App\Models\User;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    /**
     * Store student check-in.
     */
    public function checkIn(Request $request)
    {
        $student = Auth::user();
        if (!$student->isStudent()) {
            abort(403, 'Akses ditolak. Hanya siswa yang dapat melakukan absensi.');
        }

        $today = Carbon::today()->toDateString();
        $now = Carbon::now();
        $timeIn = $now->toTimeString();

        // 1. Check if already checked in today
        $existingAttendance = Attendance::where('student_id', $student->id)
            ->where('date', $today)
            ->first();

        if ($existingAttendance) {
            return back()->with('error', 'Anda sudah melakukan absensi hari ini pada pukul ' . $existingAttendance->time_in . '.');
        }

        // 2. Check if there is an approved permission for today
        $existingPermission = Permission::where('student_id', $student->id)
            ->where('date', $today)
            ->where('status', 'approved')
            ->first();

        if ($existingPermission) {
            $typeText = $existingPermission->type == 'sick' ? 'Sakit' : 'Izin';
            return back()->with('error', "Anda tidak dapat absen karena status Anda hari ini adalah: $typeText (Disetujui).");
        }

        // 3. Determine status: Late if after 08:00 AM
        $cutoffTime = Carbon::createFromTimeString('08:00:00');
        $status = $now->greaterThan($cutoffTime) ? 'late' : 'present';
        $statusText = $status == 'late' ? 'Terlambat' : 'Hadir';

        Attendance::create([
            'student_id' => $student->id,
            'date' => $today,
            'time_in' => $timeIn,
            'status' => $status,
            'notes' => $request->input('notes') ?? 'Hadir via Website',
        ]);

        return back()->with('success', "Absensi berhasil dicatat! Status: $statusText pada pukul $timeIn.");
    }

    /**
     * Display student's own attendance history.
     */
    public function studentHistory(Request $request)
    {
        $student = Auth::user();
        if (!$student->isStudent()) {
            abort(403, 'Akses ditolak. Halaman ini hanya untuk siswa.');
        }
        
        $attendances = Attendance::where('student_id', $student->id)
            ->orderBy('date', 'desc')
            ->get();

        $permissions = Permission::where('student_id', $student->id)
            ->orderBy('date', 'desc')
            ->get();

        // Combine into chronological logs
        $logs = $attendances->map(function ($item) {
            return [
                'date' => $item->date,
                'time' => $item->time_in,
                'category' => 'Absen Masuk',
                'status' => $item->status,
                'description' => $item->notes ?? '-',
                'attachment' => null,
            ];
        })->concat(
            $permissions->map(function ($item) {
                return [
                    'date' => $item->date,
                    'time' => '-',
                    'category' => 'Pengajuan Izin (' . ($item->type == 'sick' ? 'Sakit' : 'Izin') . ')',
                    'status' => $item->status, // pending, approved, rejected
                    'description' => $item->description,
                    'attachment' => $item->attachment,
                ];
            })
        )->sortByDesc('date')->values();

        // Totals for recap card
        $recap = [
            'present' => $attendances->where('status', 'present')->count(),
            'late' => $attendances->where('status', 'late')->count(),
            'sick' => $permissions->where('type', 'sick')->where('status', 'approved')->count(),
            'leave' => $permissions->where('type', 'leave')->where('status', 'approved')->count(),
            'absent' => $attendances->where('status', 'absent')->count(),
        ];

        return view('student.history', compact('logs', 'recap'));
    }

    /**
     * Teacher view for class-wise recap and attendance filtering.
     */
    public function teacherRecap(Request $request)
    {
        $user = Auth::user();
        if (!$user->isTeacher() && !$user->isAdmin()) {
            abort(403, 'Akses ditolak. Halaman ini hanya untuk guru atau admin.');
        }

        $classes = SchoolClass::all();
        
        // Filter params
        $classId = $request->input('class_id');
        $date = $request->input('date', Carbon::today()->toDateString());

        // Fetch students
        $studentsQuery = User::where('role', 'student');
        if ($classId) {
            $studentsQuery->where('class_id', $classId);
        }
        $students = $studentsQuery->with('schoolClass')->get();

        // Gather statistics for each student
        $recapData = [];
        foreach ($students as $student) {
            // Find attendance record for selected date
            $attendance = Attendance::where('student_id', $student->id)
                ->where('date', $date)
                ->first();

            // Find permission record for selected date
            $permission = Permission::where('student_id', $student->id)
                ->where('date', $date)
                ->first();

            // Determine status for this specific date
            $status = 'no_record';
            $timeIn = '-';
            $notes = '-';

            if ($attendance) {
                $status = $attendance->status; // present, late, absent
                $timeIn = $attendance->time_in;
                $notes = $attendance->notes;
            } elseif ($permission) {
                if ($permission->status == 'approved') {
                    $status = $permission->type; // sick, leave
                } else {
                    $status = 'pending_' . $permission->type;
                }
                $notes = $permission->description;
            }

            // Cumulative counts for this student (all-time recap)
            $totalPresent = Attendance::where('student_id', $student->id)->where('status', 'present')->count();
            $totalLate = Attendance::where('student_id', $student->id)->where('status', 'late')->count();
            $totalSick = Permission::where('student_id', $student->id)->where('type', 'sick')->where('status', 'approved')->count();
            $totalLeave = Permission::where('student_id', $student->id)->where('type', 'leave')->where('status', 'approved')->count();
            $totalAbsent = Attendance::where('student_id', $student->id)->where('status', 'absent')->count();

            $recapData[] = [
                'student' => $student,
                'today_status' => $status,
                'today_time' => $timeIn,
                'today_notes' => $notes,
                'stats' => [
                    'present' => $totalPresent,
                    'late' => $totalLate,
                    'sick' => $totalSick,
                    'leave' => $totalLeave,
                    'absent' => $totalAbsent,
                ]
            ];
        }

        return view('teacher.recap', compact('classes', 'classId', 'date', 'recapData'));
    }
}
