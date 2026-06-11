<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Attendance;
use App\Models\Permission;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Classes
        $classA = SchoolClass::create(['name' => 'Kelas X IPA 1']);
        $classB = SchoolClass::create(['name' => 'Kelas XI IPS 2']);
        $classC = SchoolClass::create(['name' => 'Kelas XII Bahasa']);

        // 2. Create Teachers
        $teacher1 = User::create([
            'name' => 'Budi Santoso, S.Pd.',
            'email' => 'budi.santoso@absensi.com',
            'password' => Hash::make('password123'),
            'role' => 'teacher',
            'identifier_number' => '198101012005011001',
        ]);

        $teacher2 = User::create([
            'name' => 'Retno Lestari, M.Pd.',
            'email' => 'retno.lestari@absensi.com',
            'password' => Hash::make('password123'),
            'role' => 'teacher',
            'identifier_number' => '198202022006022002',
        ]);

        $teacher3 = User::create([
            'name' => 'Ahmad Fauzi, S.Si.',
            'email' => 'ahmad.fauzi@absensi.com',
            'password' => Hash::make('password123'),
            'role' => 'teacher',
            'identifier_number' => '198303032007031003',
        ]);

        // 3. Create Admin
        User::create([
            'name' => 'Administrator Absensi',
            'email' => 'admin@absensi.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'identifier_number' => '999988887777',
        ]);

        // 4. Create Subjects
        Subject::create([
            'name' => 'Matematika',
            'teacher_id' => $teacher1->id,
        ]);

        Subject::create([
            'name' => 'Bahasa Inggris',
            'teacher_id' => $teacher2->id,
        ]);

        Subject::create([
            'name' => 'Fisika',
            'teacher_id' => $teacher3->id,
        ]);

        // 5. Create Students
        $student1 = User::create([
            'name' => 'Alif Ramadhan',
            'email' => 'alif@absensi.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
            'class_id' => $classA->id,
            'identifier_number' => '1001110001',
        ]);

        $student2 = User::create([
            'name' => 'Citra Amalia',
            'email' => 'citra@absensi.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
            'class_id' => $classA->id,
            'identifier_number' => '1001110002',
        ]);

        $student3 = User::create([
            'name' => 'Dimas Wibowo',
            'email' => 'dimas@absensi.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
            'class_id' => $classB->id,
            'identifier_number' => '1001110003',
        ]);

        $student4 = User::create([
            'name' => 'Eka Putri',
            'email' => 'eka@absensi.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
            'class_id' => $classB->id,
            'identifier_number' => '1001110004',
        ]);

        // 6. Create Historical Attendance (for past 5 school days)
        $today = Carbon::today();
        
        // Let's seed for the last 5 days
        for ($i = 5; $i >= 1; $i--) {
            $date = Carbon::today()->subDays($i);
            
            // Skip weekends
            if ($date->isWeekend()) {
                continue;
            }

            // Alif present on time
            Attendance::create([
                'student_id' => $student1->id,
                'date' => $date->toDateString(),
                'time_in' => '07:15:00',
                'status' => 'present',
                'notes' => 'Hadir tepat waktu',
            ]);

            // Citra: 1 day late, others present
            if ($i == 3) {
                Attendance::create([
                    'student_id' => $student2->id,
                    'date' => $date->toDateString(),
                    'time_in' => '08:15:00',
                    'status' => 'late',
                    'notes' => 'Terlambat karena macet',
                ]);
            } else {
                Attendance::create([
                    'student_id' => $student2->id,
                    'date' => $date->toDateString(),
                    'time_in' => '07:25:00',
                    'status' => 'present',
                    'notes' => 'Hadir tepat waktu',
                ]);
            }

            // Dimas: 1 day sick permission
            if ($i == 2) {
                Permission::create([
                    'student_id' => $student3->id,
                    'date' => $date->toDateString(),
                    'type' => 'sick',
                    'description' => 'Sakit demam dan flu, surat dokter terlampir.',
                    'status' => 'approved',
                    'approved_by' => $teacher1->id,
                ]);
            } else {
                Attendance::create([
                    'student_id' => $student3->id,
                    'date' => $date->toDateString(),
                    'time_in' => '07:10:00',
                    'status' => 'present',
                    'notes' => 'Hadir tepat waktu',
                ]);
            }

            // Eka present on time
            Attendance::create([
                'student_id' => $student4->id,
                'date' => $date->toDateString(),
                'time_in' => '07:30:00',
                'status' => 'present',
                'notes' => 'Hadir tepat waktu',
            ]);
        }

        // Add 1 pending permission request for Alif
        Permission::create([
            'student_id' => $student1->id,
            'date' => Carbon::tomorrow()->toDateString(),
            'type' => 'leave',
            'description' => 'Izin menghadiri acara keluarga di luar kota.',
            'status' => 'pending',
        ]);
    }
}
