<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Permission;
use Carbon\Carbon;

class PermissionController extends Controller
{
    /**
     * Show permission request form and student's submitted requests.
     */
    public function studentIndex()
    {
        $student = Auth::user();
        if (!$student->isStudent()) {
            abort(403, 'Akses ditolak. Halaman ini hanya untuk siswa.');
        }
        
        $myPermissions = Permission::where('student_id', $student->id)
            ->orderBy('date', 'desc')
            ->get();

        return view('student.permission', compact('myPermissions'));
    }

    /**
     * Store student permission request (Izin / Sakit).
     */
    public function store(Request $request)
    {
        $student = Auth::user();
        if (!$student->isStudent()) {
            abort(403, 'Akses ditolak. Hanya siswa yang dapat mengajukan izin.');
        }

        $request->validate([
            'date' => 'required|date|after_or_equal:today',
            'type' => 'required|in:sick,leave',
            'description' => 'required|string|min:10',
            'attachment' => 'nullable|file|mimes:jpeg,jpg,png,pdf|max:2048',
        ], [
            'date.required' => 'Tanggal izin wajib dipilih.',
            'date.after_or_equal' => 'Tanggal izin minimal hari ini.',
            'type.required' => 'Tipe izin wajib dipilih.',
            'description.required' => 'Keterangan izin wajib diisi.',
            'description.min' => 'Keterangan izin minimal 10 karakter.',
            'attachment.mimes' => 'Format lampiran harus berupa JPG, PNG, atau PDF.',
            'attachment.max' => 'Ukuran lampiran maksimal 2MB.',
        ]);

        $date = $request->input('date');

        // Check if there is already an attendance record for this date
        $attendanceExists = \App\Models\Attendance::where('student_id', $student->id)
            ->where('date', $date)
            ->exists();

        if ($attendanceExists) {
            return back()->with('error', 'Anda sudah melakukan absensi masuk pada tanggal tersebut. Pengajuan izin dibatalkan.');
        }

        // Check if there is already a permission request for this date
        $permissionExists = Permission::where('student_id', $student->id)
            ->where('date', $date)
            ->exists();

        if ($permissionExists) {
            return back()->with('error', 'Anda sudah mengajukan izin pada tanggal tersebut.');
        }

        // Handle attachment upload
        $attachmentName = null;
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $attachmentName = time() . '_' . $student->id . '.' . $file->getClientOriginalExtension();
            
            // Save inside public/uploads/permissions
            $uploadPath = public_path('uploads/permissions');
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }
            $file->move($uploadPath, $attachmentName);
        }

        Permission::create([
            'student_id' => $student->id,
            'date' => $date,
            'type' => $request->input('type'),
            'description' => $request->input('description'),
            'attachment' => $attachmentName,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Pengajuan izin berhasil dikirim dan menunggu persetujuan guru.');
    }

    /**
     * Teacher view for listing permissions.
     */
    public function teacherIndex(Request $request)
    {
        $user = Auth::user();
        if (!$user->isTeacher() && !$user->isAdmin()) {
            abort(403, 'Akses ditolak. Halaman ini hanya untuk guru atau admin.');
        }

        $status = $request->input('status', 'all');

        $query = Permission::with('student.schoolClass')->orderBy('date', 'desc');

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $permissions = $query->get();

        return view('teacher.permissions', compact('permissions', 'status'));
    }

    /**
     * Teacher approval action.
     */
    public function approve($id)
    {
        $user = Auth::user();
        if (!$user->isTeacher() && !$user->isAdmin()) {
            abort(403, 'Akses ditolak. Hanya guru atau admin yang dapat memproses izin.');
        }

        $permission = Permission::findOrFail($id);

        $permission->update([
            'status' => 'approved',
            'approved_by' => $user->id,
        ]);

        // If there was an attendance record for this student on this day (e.g. they were marked absent),
        // we can delete it so the permission overrides it, or leave it. Usually permission overrides.
        \App\Models\Attendance::where('student_id', $permission->student_id)
            ->where('date', $permission->date)
            ->delete();

        return back()->with('success', 'Pengajuan izin ' . $permission->student->name . ' telah DISETUJUI.');
    }

    /**
     * Teacher rejection action.
     */
    public function reject($id)
    {
        $user = Auth::user();
        if (!$user->isTeacher() && !$user->isAdmin()) {
            abort(403, 'Akses ditolak. Hanya guru atau admin yang dapat memproses izin.');
        }

        $permission = Permission::findOrFail($id);

        $permission->update([
            'status' => 'rejected',
            'approved_by' => $user->id,
        ]);

        return back()->with('success', 'Pengajuan izin ' . $permission->student->name . ' telah DITOLAK.');
    }
}
