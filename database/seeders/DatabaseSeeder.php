<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Classroom;
use App\Models\Subject;
use App\Models\Schedule;
use App\Models\Announcement;
use App\Models\Grade;
use App\Models\Attendance;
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
        // 1. Create Admin
        $admin = User::create([
            'name' => 'Admin Sistem Terpadu Akademik',
            'email' => 'admin@sendusari.sch.id',
            'identity_number' => 'ADM001',
            'role' => 'admin',
            'password' => Hash::make('password'),
            'avatar' => null,
            'phone' => '081234567890',
            'address' => 'Tawangsari, Sukoharjo',
            'gender' => 'L',
        ]);

        // 2. Create Kepala Sekolah
        $kepsek = User::create([
            'name' => 'Drs. Bambang Sugeng, M.Pd.',
            'email' => 'bambang@sendusari.sch.id',
            'identity_number' => '197005121995121001',
            'role' => 'kepala_sekolah',
            'password' => Hash::make('password'),
            'avatar' => null,
            'phone' => '081234567891',
            'address' => 'Solo, Jawa Tengah',
            'gender' => 'L',
        ]);

        // 3. Create Teachers (Guru)
        $guru1 = User::create([
            'name' => 'Sri Wahyuni, S.Pd.',
            'email' => 'sri@sendusari.sch.id',
            'identity_number' => '198004032005012002',
            'role' => 'guru',
            'password' => Hash::make('password'),
            'avatar' => null,
            'phone' => '081234567892',
            'address' => 'Sukoharjo, Jawa Tengah',
            'gender' => 'P',
        ]);

        $guru2 = User::create([
            'name' => 'Joko Susilo, M.Si.',
            'email' => 'joko@sendusari.sch.id',
            'identity_number' => '197811122008011003',
            'role' => 'guru',
            'password' => Hash::make('password'),
            'avatar' => null,
            'phone' => '081234567893',
            'address' => 'Karanganyar, Jawa Tengah',
            'gender' => 'L',
        ]);

        $guru3 = User::create([
            'name' => 'Rina Lestari, S.Pd.',
            'email' => 'rina@sendusari.sch.id',
            'identity_number' => '198502252010012004',
            'role' => 'guru',
            'password' => Hash::make('password'),
            'avatar' => null,
            'phone' => '081234567894',
            'address' => 'Boyolali, Jawa Tengah',
            'gender' => 'P',
        ]);

        // 4. Create Students (Siswa)
        $studentsData = [
            ['name' => 'Ahmad Fauzi', 'email' => 'fauzi@sendusari.sch.id', 'nis' => '24001', 'gender' => 'L'],
            ['name' => 'Budi Santoso', 'email' => 'budi@sendusari.sch.id', 'nis' => '24002', 'gender' => 'L'],
            ['name' => 'Citra Lestari', 'email' => 'citra@sendusari.sch.id', 'nis' => '24003', 'gender' => 'P'],
            ['name' => 'Dinda Rahmawati', 'email' => 'dinda@sendusari.sch.id', 'nis' => '24004', 'gender' => 'P'],
            ['name' => 'Eko Prasetyo', 'email' => 'eko@sendusari.sch.id', 'nis' => '24005', 'gender' => 'L'],
        ];

        $students = [];
        foreach ($studentsData as $i => $data) {
            $students[] = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'identity_number' => $data['nis'],
                'role' => 'siswa',
                'password' => Hash::make('password'),
                'avatar' => null,
                'phone' => '08571234567' . $i,
                'address' => 'Desa Tawangsari RT 0' . ($i + 1) . '/02, Sukoharjo',
                'gender' => $data['gender'],
            ]);
        }

        // 5. Create Classroom
        $classroom = Classroom::create([
            'name' => 'Kelas VII A',
            'academic_year' => '2025/2026',
            'homeroom_teacher_id' => $guru1->id,
        ]);

        // Enroll students in classroom
        foreach ($students as $student) {
            $classroom->students()->attach($student->id);
        }

        // 6. Create Subjects
        $sub1 = Subject::create([
            'name' => 'Matematika',
            'code' => 'MTK',
            'teacher_id' => $guru1->id,
        ]);

        $sub2 = Subject::create([
            'name' => 'Ilmu Pengetahuan Alam',
            'code' => 'IPA',
            'teacher_id' => $guru2->id,
        ]);

        $sub3 = Subject::create([
            'name' => 'Bahasa Indonesia',
            'code' => 'BIND',
            'teacher_id' => $guru3->id,
        ]);

        // 7. Create Schedules
        Schedule::create([
            'classroom_id' => $classroom->id,
            'subject_id' => $sub1->id,
            'day' => 'Senin',
            'start_time' => '07:30:00',
            'end_time' => '09:00:00',
            'room' => 'Ruang Kelas VII A',
        ]);

        Schedule::create([
            'classroom_id' => $classroom->id,
            'subject_id' => $sub3->id,
            'day' => 'Senin',
            'start_time' => '09:30:00',
            'end_time' => '11:00:00',
            'room' => 'Ruang Kelas VII A',
        ]);

        Schedule::create([
            'classroom_id' => $classroom->id,
            'subject_id' => $sub2->id,
            'day' => 'Selasa',
            'start_time' => '07:30:00',
            'end_time' => '09:00:00',
            'room' => 'Laboratorium IPA',
        ]);

        Schedule::create([
            'classroom_id' => $classroom->id,
            'subject_id' => $sub1->id,
            'day' => 'Rabu',
            'start_time' => '07:30:00',
            'end_time' => '09:00:00',
            'room' => 'Ruang Kelas VII A',
        ]);

        Schedule::create([
            'classroom_id' => $classroom->id,
            'subject_id' => $sub2->id,
            'day' => 'Kamis',
            'start_time' => '09:30:00',
            'end_time' => '11:00:00',
            'room' => 'Ruang Kelas VII A',
        ]);

        // 8. Create Announcements
        Announcement::create([
            'title' => 'Jadwal Penilaian Tengah Semester (PTS) Gasal',
            'content' => 'Diberitahukan kepada seluruh siswa kelas VII, VIII, dan IX bahwa Penilaian Tengah Semester (PTS) Gasal akan diselenggarakan secara online mulai tanggal 14 September 2026. Harap mempersiapkan diri dan memastikan akun Sistem Terpadu Akademik masing-masing dapat digunakan dengan baik.',
            'category' => 'akademik',
            'author_id' => $admin->id,
        ]);

        Announcement::create([
            'title' => 'Peringatan Hari Kemerdekaan RI ke-81',
            'content' => 'Dalam rangka memperingati Hari Kemerdekaan Republik Indonesia, SMPN 2 Tawangsari akan mengadakan berbagai perlombaan antar kelas pada tanggal 15-16 Agustus 2026. Setiap kelas wajib mengirimkan perwakilan untuk masing-masing cabang lomba. Pendaftaran melalui Wali Kelas.',
            'category' => 'agenda',
            'author_id' => $guru1->id,
        ]);

        Announcement::create([
            'title' => 'Sosialisasi Protokol Kesehatan Sekolah',
            'content' => 'Guna menjaga kesehatan bersama di lingkungan sekolah, diharapkan seluruh siswa dan staf pengajar untuk selalu menjaga kebersihan kelas, mencuci tangan sebelum masuk kelas, dan membuang sampah pada tempatnya.',
            'category' => 'umum',
            'author_id' => $kepsek->id,
        ]);

        // 9. Create Grades
        $gradesPreset = [
            // Student 1 (Ahmad Fauzi)
            ['student' => $students[0], 'subject' => $sub1, 'daily' => 85, 'uts' => 80, 'uas' => 88, 'notes' => 'Sangat memahami materi aljabar.'],
            ['student' => $students[0], 'subject' => $sub2, 'daily' => 90, 'uts' => 85, 'uas' => 92, 'notes' => 'Sangat aktif dalam praktikum IPA.'],
            ['student' => $students[0], 'subject' => $sub3, 'daily' => 80, 'uts' => 82, 'uas' => 85, 'notes' => 'Kemampuan menulis essay cukup baik.'],

            // Student 2 (Budi Santoso)
            ['student' => $students[1], 'subject' => $sub1, 'daily' => 75, 'uts' => 70, 'uas' => 78, 'notes' => 'Perlu lebih banyak latihan soal geometri.'],
            ['student' => $students[1], 'subject' => $sub2, 'daily' => 82, 'uts' => 80, 'uas' => 84, 'notes' => 'Pemahaman materi ekosistem baik.'],
            ['student' => $students[1], 'subject' => $sub3, 'daily' => 88, 'uts' => 85, 'uas' => 90, 'notes' => 'Sangat baik dalam tata bahasa Indonesia.'],

            // Student 3 (Citra Lestari)
            ['student' => $students[2], 'subject' => $sub1, 'daily' => 95, 'uts' => 92, 'uas' => 96, 'notes' => 'Prestasi luar biasa, pertahankan!'],
            ['student' => $students[2], 'subject' => $sub2, 'daily' => 92, 'uts' => 90, 'uas' => 94, 'notes' => 'Sangat baik dalam teori maupun praktek.'],
            ['student' => $students[2], 'subject' => $sub3, 'daily' => 90, 'uts' => 92, 'uas' => 92, 'notes' => 'Kreatif dalam membuat puisi.'],

            // Student 4 (Dinda Rahmawati)
            ['student' => $students[3], 'subject' => $sub1, 'daily' => 70, 'uts' => 75, 'uas' => 72, 'notes' => 'Tingkatkan fokus saat pelajaran matematika.'],
            ['student' => $students[3], 'subject' => $sub2, 'daily' => 78, 'uts' => 80, 'uas' => 76, 'notes' => 'Cukup menguasai materi biologi.'],
            ['student' => $students[3], 'subject' => $sub3, 'daily' => 84, 'uts' => 82, 'uas' => 86, 'notes' => 'Sangat komunikatif saat presentasi.'],

            // Student 5 (Eko Prasetyo)
            ['student' => $students[4], 'subject' => $sub1, 'daily' => 80, 'uts' => 78, 'uas' => 82, 'notes' => 'Hasil pengerjaan tugas konsisten.'],
            ['student' => $students[4], 'subject' => $sub2, 'daily' => 85, 'uts' => 82, 'uas' => 88, 'notes' => 'Pemahaman fisika dasar sangat baik.'],
            ['student' => $students[4], 'subject' => $sub3, 'daily' => 78, 'uts' => 80, 'uas' => 76, 'notes' => 'Perbanyak membaca buku sastra.'],
        ];

        foreach ($gradesPreset as $gp) {
            $final = ($gp['daily'] * 0.4) + ($gp['uts'] * 0.3) + ($gp['uas'] * 0.3);
            Grade::create([
                'student_id' => $gp['student']->id,
                'subject_id' => $gp['subject']->id,
                'academic_year' => '2025/2026',
                'semester' => 2,
                'daily_grade' => $gp['daily'],
                'uts' => $gp['uts'],
                'uas' => $gp['uas'],
                'final_grade' => round($final, 2),
                'notes' => $gp['notes'],
            ]);
        }

        // 10. Create Attendances
        // Generate attendance for the last 15 days excluding weekends
        $startDate = Carbon::now()->subDays(20);
        $endDate = Carbon::now();

        for ($date = $startDate; $date->lte($endDate); $date->addDay()) {
            if ($date->isWeekend()) {
                continue;
            }

            foreach ($students as $student) {
                // Random status with bias towards 'hadir'
                $rand = rand(1, 100);
                if ($rand <= 90) {
                    $status = 'hadir';
                    $notes = null;
                } elseif ($rand <= 94) {
                    $status = 'sakit';
                    $notes = 'Surat dokter / sakit';
                } elseif ($rand <= 98) {
                    $status = 'izin';
                    $notes = 'Izin keperluan keluarga';
                } else {
                    $status = 'alpha';
                    $notes = 'Tanpa keterangan';
                }

                Attendance::create([
                    'student_id' => $student->id,
                    'date' => $date->format('Y-m-d'),
                    'status' => $status,
                    'notes' => $notes,
                ]);
            }
        }
    }
}
