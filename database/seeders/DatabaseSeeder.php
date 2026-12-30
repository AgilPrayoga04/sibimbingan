<?php

namespace Database\Seeders;

use App\Models\GuidanceLog;
use App\Models\GuidanceSchedule;
use App\Models\Revision;
use App\Models\Thesis;
use App\Models\ThesisChapter;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Prodi SI UIGM',
            'email' => 'admin@sibimbingan.test',
            'role' => 'admin',
            'nim_nidn' => 'ADM-SI-001',
            'program_study' => 'S1 Sistem Informasi',
            'phone' => '0711-000000',
            'password' => Hash::make('password123'),
        ]);

        // 3 Demo Lecturers (fictional names & demo IDs)
        $dosen1 = User::create([
            'name' => 'Dr. Ardiansyah Pratama, M.Kom.',
            'email' => 'dosen@sibimbingan.test',
            'role' => 'dosen',
            'nim_nidn' => 'DEMO-DSN-01',
            'program_study' => 'S1 Sistem Informasi',
            'phone' => '0812-0000-1122',
            'password' => Hash::make('password123'),
        ]);

        $dosen2 = User::create([
            'name' => 'Dian Kartika, M.T.I.',
            'email' => 'dian.dosen@sibimbingan.test',
            'role' => 'dosen',
            'nim_nidn' => 'DEMO-DSN-02',
            'program_study' => 'S1 Sistem Informasi',
            'phone' => '0813-0000-4455',
            'password' => Hash::make('password123'),
        ]);

        $dosen3 = User::create([
            'name' => 'Fauzan Hakim, M.Kom.',
            'email' => 'fauzan.dosen@sibimbingan.test',
            'role' => 'dosen',
            'nim_nidn' => 'DEMO-DSN-03',
            'program_study' => 'S1 Sistem Informasi',
            'phone' => '0811-0000-7788',
            'password' => Hash::make('password123'),
        ]);

        // Primary Student (Agil Prayoga)
        $agil = User::create([
            'name' => 'Agil Prayoga',
            'email' => 'mahasiswa@sibimbingan.test',
            'role' => 'mahasiswa',
            'nim_nidn' => '2024210123',
            'program_study' => 'S1 Sistem Informasi',
            'phone' => '085609243912',
            'password' => Hash::make('password123'),
        ]);

        $thesis1 = Thesis::create([
            'student_id' => $agil->id,
            'supervisor_id' => $dosen1->id,
            'title' => 'Rancang Bangun Sistem Informasi Tracking Bimbingan Skripsi dan Logbook Digital Berbasis Web',
            'topic_area' => 'Rekayasa Sistem Informasi',
            'academic_year' => '2026/2027',
            'status' => 'bimbingan',
            'progress_percent' => 0,
        ]);

        $chapterMeta = [
            ['PROPOSAL', 'Proposal Skripsi (Sempro)', 1],
            ['BAB_1', 'Bab I: Pendahuluan', 2],
            ['BAB_2', 'Bab II: Tinjauan Pustaka & Landasan Teori', 3],
            ['BAB_3', 'Bab III: Analisis & Perancangan Sistem (DFD/ERD/UML)', 4],
            ['BAB_4', 'Bab IV: Implementasi & Pengujian Sistem', 5],
            ['BAB_5', 'Bab V: Kesimpulan & Saran', 6],
            ['SIDANG', 'Kelengkapan Sidang Akhir', 7],
        ];

        $agilStatuses = ['disetujui', 'disetujui', 'disetujui', 'revisi', 'diajukan', 'belum', 'belum'];
        $chapters1 = [];
        foreach ($chapterMeta as $idx => [$code, $name, $order]) {
            $st = $agilStatuses[$idx];
            $chapters1[$code] = ThesisChapter::create([
                'thesis_id' => $thesis1->id,
                'chapter_code' => $code,
                'chapter_name' => $name,
                'order_index' => $order,
                'status' => $st,
                'document_url' => null,
                'student_note' => $st === 'diajukan' ? 'Sudah melengkapi pengujian endpoint REST API & tampilan dashboard multi-role.' : null,
                'submitted_at' => $st !== 'belum' ? now()->subDays(12 - $order) : null,
                'approved_at' => $st === 'disetujui' ? now()->subDays(10 - $order) : null,
            ]);
            if ($st !== 'belum') {
                $chapters1[$code]->update(['document_url' => '/chapters/' . $chapters1[$code]->id . '/preview']);
            }
        }
        $thesis1->recalculateProgress();

        Revision::create([
            'chapter_id' => $chapters1['BAB_3']->id,
            'author_id' => $dosen1->id,
            'version_label' => 'v1.2',
            'notes' => 'Tambahkan kardinalitas 1:N pada relasi thesis_chapters ke revisions di ERD serta perjelas alur verifikasi logbook di Activity Diagram.',
            'status' => 'open',
        ]);

        Revision::create([
            'chapter_id' => $chapters1['BAB_2']->id,
            'author_id' => $dosen1->id,
            'version_label' => 'v1.0',
            'notes' => 'Perbarui referensi jurnal terkait sistem informasi akademik minimal 5 tahun terakhir.',
            'status' => 'resolved',
            'resolved_at' => now()->subDays(6),
        ]);

        $schedDone = GuidanceSchedule::create([
            'thesis_id' => $thesis1->id,
            'student_id' => $agil->id,
            'supervisor_id' => $dosen1->id,
            'scheduled_at' => now()->subDays(5)->setTime(10, 0),
            'mode' => 'offline',
            'location_or_link' => 'Ruang Dosen FIKOM Lt. 3',
            'agenda' => 'Review ERD 6 entitas & Activity Diagram Bab III',
            'status' => 'selesai',
            'lecturer_note' => 'Struktur tabel sudah ternormalisasi 3NF, tinggal lengkapi notasi kardinalitas.',
        ]);

        GuidanceSchedule::create([
            'thesis_id' => $thesis1->id,
            'student_id' => $agil->id,
            'supervisor_id' => $dosen1->id,
            'scheduled_at' => now()->addDays(2)->setTime(13, 30),
            'mode' => 'online',
            'location_or_link' => 'https://meet.google.com/demo-sibimbingan',
            'agenda' => 'Demo modul logbook digital, export PDF & revisi Bab III',
            'status' => 'menunggu',
        ]);

        GuidanceLog::create([
            'thesis_id' => $thesis1->id,
            'schedule_id' => $schedDone->id,
            'chapter_id' => $chapters1['BAB_3']->id,
            'session_number' => 1,
            'meeting_date' => now()->subDays(14)->toDateString(),
            'discussion_summary' => 'Penetapan judul, ruang lingkup 3 aktor (Mahasiswa, Dosen, Admin Prodi), dan persetujuan Proposal.',
            'action_items' => 'Lanjut menyusun Bab I dan Bab II dengan referensi jurnal terbaru.',
            'verified_by_lecturer' => true,
            'verified_at' => now()->subDays(13),
        ]);

        GuidanceLog::create([
            'thesis_id' => $thesis1->id,
            'schedule_id' => $schedDone->id,
            'chapter_id' => $chapters1['BAB_3']->id,
            'session_number' => 2,
            'meeting_date' => now()->subDays(5)->toDateString(),
            'discussion_summary' => 'Evaluasi DFD Level 0-1, skema 6 tabel MySQL/Laravel, dan alur validasi status bab.',
            'action_items' => 'Perbaiki kardinalitas ERD Bab III lalu mulai implementasi Bab IV.',
            'verified_by_lecturer' => true,
            'verified_at' => now()->subDays(4),
        ]);

        GuidanceLog::create([
            'thesis_id' => $thesis1->id,
            'chapter_id' => $chapters1['BAB_4']->id,
            'session_number' => 3,
            'meeting_date' => now()->toDateString(),
            'discussion_summary' => 'Implementasi autentikasi multi-role, tracking progres per bab, serta REST API JSON.',
            'action_items' => 'Menunggu verifikasi dosen pada pertemuan berikutnya.',
            'verified_by_lecturer' => false,
        ]);

        // Additional Demo Students & Theses across all 3 Lecturers
        $extraTheses = [
            [
                'name' => 'Nadia Putri Lestari',
                'email' => 'nadia@sibimbingan.test',
                'nim' => '2024210078',
                'supervisor' => $dosen1,
                'title' => 'Sistem Pendukung Keputusan Evaluasi Kinerja Layanan IT Menggunakan Metode SAW',
                'topic' => 'Sistem Pendukung Keputusan',
                'statuses' => ['disetujui', 'diajukan', 'belum', 'belum', 'belum', 'belum', 'belum'],
                'logs' => [true, false],
                'hasPendingSchedule' => true,
            ],
            [
                'name' => 'Fajar Ramadhan',
                'email' => 'fajar@sibimbingan.test',
                'nim' => '2024210012',
                'supervisor' => $dosen1,
                'title' => 'Implementasi REST API Manajemen Aset Laboratorium Komputer Berbasis Laravel',
                'topic' => 'Rekayasa Perangkat Lunak',
                'statuses' => ['disetujui', 'disetujui', 'disetujui', 'disetujui', 'disetujui', 'disetujui', 'disetujui'],
                'logs' => [true, true, true, true, true],
                'hasPendingSchedule' => false,
            ],
            [
                'name' => 'Siti Aisyah Wulandari',
                'email' => 'siti@sibimbingan.test',
                'nim' => '2024210034',
                'supervisor' => $dosen2,
                'title' => 'Analisis Kualitas Layanan Aplikasi E-Government Daerah Menggunakan Metode WebQual 4.0',
                'topic' => 'E-Government & Audit SI',
                'statuses' => ['disetujui', 'disetujui', 'disetujui', 'disetujui', 'disetujui', 'diajukan', 'belum'],
                'logs' => [true, true, true, true],
                'hasPendingSchedule' => true,
            ],
            [
                'name' => 'Bagas Aditya Saputra',
                'email' => 'bagas@sibimbingan.test',
                'nim' => '2024210056',
                'supervisor' => $dosen2,
                'title' => 'Perancangan Sistem Informasi Inventaris & Pemeliharaan Perangkat Jaringan Berbasis Web',
                'topic' => 'Manajemen Infrastruktur TI',
                'statuses' => ['disetujui', 'disetujui', 'revisi', 'belum', 'belum', 'belum', 'belum'],
                'logs' => [true, true],
                'hasPendingSchedule' => false,
            ],
            [
                'name' => 'Dimas Kurniawan',
                'email' => 'dimas@sibimbingan.test',
                'nim' => '2024210064',
                'supervisor' => $dosen3,
                'title' => 'Dashboard Visualisasi Data Kunjungan & Retensi Pelanggan UMKM Berbasis Business Intelligence',
                'topic' => 'Business Intelligence',
                'statuses' => ['disetujui', 'disetujui', 'disetujui', 'disetujui', 'diajukan', 'belum', 'belum'],
                'logs' => [true, true, true, false],
                'hasPendingSchedule' => true,
            ],
        ];

        foreach ($extraTheses as $item) {
            $stu = User::create([
                'name' => $item['name'],
                'email' => $item['email'],
                'role' => 'mahasiswa',
                'nim_nidn' => $item['nim'],
                'program_study' => 'S1 Sistem Informasi',
                'phone' => '0852-0000-' . substr($item['nim'], -4),
                'password' => Hash::make('password123'),
            ]);

            $th = Thesis::create([
                'student_id' => $stu->id,
                'supervisor_id' => $item['supervisor']->id,
                'title' => $item['title'],
                'topic_area' => $item['topic'],
                'academic_year' => '2026/2027',
                'status' => 'bimbingan',
                'progress_percent' => 0,
            ]);

            $lastChapter = null;
            foreach ($chapterMeta as $idx => [$code, $name, $order]) {
                $st = $item['statuses'][$idx];
                $ch = ThesisChapter::create([
                    'thesis_id' => $th->id,
                    'chapter_code' => $code,
                    'chapter_name' => $name,
                    'order_index' => $order,
                    'status' => $st,
                    'document_url' => null,
                    'submitted_at' => $st !== 'belum' ? now()->subDays(15 - $order) : null,
                    'approved_at' => $st === 'disetujui' ? now()->subDays(12 - $order) : null,
                ]);
                if ($st !== 'belum') {
                    $ch->update(['document_url' => '/chapters/' . $ch->id . '/preview']);
                    $lastChapter = $ch;
                }
            }
            $th->recalculateProgress();

            foreach ($item['logs'] as $logIdx => $verified) {
                GuidanceLog::create([
                    'thesis_id' => $th->id,
                    'chapter_id' => $lastChapter?->id,
                    'session_number' => $logIdx + 1,
                    'meeting_date' => now()->subDays((count($item['logs']) - $logIdx) * 4)->toDateString(),
                    'discussion_summary' => 'Diskusi progres penyusunan skripsi dan validasi hasil evaluasi bab.',
                    'action_items' => $verified ? 'Lanjut ke tahap bab berikutnya.' : 'Menunggu paraf verifikasi dosen.',
                    'verified_by_lecturer' => $verified,
                    'verified_at' => $verified ? now()->subDays((count($item['logs']) - $logIdx) * 3) : null,
                ]);
            }

            if ($item['hasPendingSchedule']) {
                GuidanceSchedule::create([
                    'thesis_id' => $th->id,
                    'student_id' => $stu->id,
                    'supervisor_id' => $item['supervisor']->id,
                    'scheduled_at' => now()->addDays(3)->setTime(10, 0),
                    'mode' => 'offline',
                    'location_or_link' => 'Ruang Dosen FIKOM',
                    'agenda' => 'Konsultasi progres bab & revisi dokumen',
                    'status' => 'menunggu',
                ]);
            }
        }

        // Unassigned Demo Student (for testing Admin Prodi "+ Plotting Skripsi")
        User::create([
            'name' => 'Rizky Pratama',
            'email' => 'rizky@sibimbingan.test',
            'role' => 'mahasiswa',
            'nim_nidn' => '2024210099',
            'program_study' => 'S1 Sistem Informasi',
            'phone' => '0853-0000-7711',
            'password' => Hash::make('password123'),
        ]);
    }
}
