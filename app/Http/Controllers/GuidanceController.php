<?php

namespace App\Http\Controllers;

use App\Models\GuidanceLog;
use App\Models\GuidanceSchedule;
use App\Models\Revision;
use App\Models\Thesis;
use App\Models\ThesisChapter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class GuidanceController extends Controller
{
    public function submitChapter(Request $request, ThesisChapter $chapter): RedirectResponse
    {
        $user = $request->user();
        $thesis = $chapter->thesis;

        if ($thesis->student_id !== $user->id) {
            abort(403);
        }

        $data = $request->validate([
            'document_url' => ['required', 'url', 'max:255'],
            'student_note' => ['nullable', 'string', 'max:600'],
        ]);

        $chapter->update([
            'document_url' => $data['document_url'],
            'student_note' => $data['student_note'] ?? null,
            'status' => 'diajukan',
            'submitted_at' => now(),
        ]);

        $chapter->revisions()->where('status', 'open')->update([
            'status' => 'resolved',
            'resolved_at' => now(),
        ]);

        return back()->with('status', "Bab {$chapter->chapter_code} berhasil diajukan ke dosen pembimbing.");
    }

    public function reviewChapter(Request $request, ThesisChapter $chapter): RedirectResponse
    {
        $user = $request->user();
        $thesis = $chapter->thesis;

        if (! $user->isAdmin() && $thesis->supervisor_id !== $user->id) {
            abort(403);
        }

        $data = $request->validate([
            'decision' => ['required', 'in:disetujui,revisi'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'version_label' => ['nullable', 'string', 'max:20'],
        ]);

        $chapter->update([
            'status' => $data['decision'],
            'approved_at' => $data['decision'] === 'disetujui' ? now() : null,
        ]);

        if ($data['decision'] === 'revisi' && ! empty($data['notes'])) {
            Revision::create([
                'chapter_id' => $chapter->id,
                'author_id' => $user->id,
                'version_label' => $data['version_label'] ?: 'v1.' . ($chapter->revisions()->count() + 1),
                'notes' => $data['notes'],
                'status' => 'open',
            ]);
        }

        if ($data['decision'] === 'disetujui') {
            $chapter->revisions()->where('status', 'open')->update([
                'status' => 'resolved',
                'resolved_at' => now(),
            ]);
        }

        $thesis->recalculateProgress();

        return back()->with('status', "Status {$chapter->chapter_name} diperbarui menjadi {$data['decision']}.");
    }

    public function storeSchedule(Request $request): RedirectResponse
    {
        $user = $request->user();
        $thesis = Thesis::where('student_id', $user->id)->firstOrFail();

        $data = $request->validate([
            'scheduled_at' => ['required', 'date', 'after:now'],
            'mode' => ['required', 'in:offline,online'],
            'location_or_link' => ['nullable', 'string', 'max:255'],
            'agenda' => ['required', 'string', 'max:255'],
        ]);

        GuidanceSchedule::create([
            'thesis_id' => $thesis->id,
            'student_id' => $user->id,
            'supervisor_id' => $thesis->supervisor_id,
            'scheduled_at' => $data['scheduled_at'],
            'mode' => $data['mode'],
            'location_or_link' => $data['location_or_link'] ?: ($data['mode'] === 'offline' ? 'Ruang Dosen FIKOM UIGM' : 'Link Meet menyusul'),
            'agenda' => $data['agenda'],
            'status' => 'menunggu',
        ]);

        return back()->with('status', 'Pengajuan jadwal bimbingan berhasil dikirim.');
    }

    public function updateScheduleStatus(Request $request, GuidanceSchedule $schedule): RedirectResponse
    {
        $user = $request->user();
        if (! $user->isAdmin() && $schedule->supervisor_id !== $user->id) {
            abort(403);
        }

        $data = $request->validate([
            'status' => ['required', 'in:disetujui,ditolak,selesai'],
            'lecturer_note' => ['nullable', 'string', 'max:500'],
        ]);

        $schedule->update($data);

        return back()->with('status', "Jadwal bimbingan diperbarui menjadi {$data['status']}.");
    }

    public function storeLog(Request $request): RedirectResponse
    {
        $user = $request->user();
        $thesis = Thesis::where('student_id', $user->id)->firstOrFail();

        $data = $request->validate([
            'chapter_id' => ['nullable', 'exists:thesis_chapters,id'],
            'meeting_date' => ['required', 'date'],
            'discussion_summary' => ['required', 'string', 'max:1000'],
            'action_items' => ['nullable', 'string', 'max:600'],
        ]);

        $nextSession = ((int) $thesis->logs()->max('session_number')) + 1;

        GuidanceLog::create([
            'thesis_id' => $thesis->id,
            'chapter_id' => $data['chapter_id'] ?? null,
            'session_number' => $nextSession,
            'meeting_date' => $data['meeting_date'],
            'discussion_summary' => $data['discussion_summary'],
            'action_items' => $data['action_items'] ?? null,
            'verified_by_lecturer' => false,
        ]);

        return back()->with('status', "Logbook pertemuan ke-{$nextSession} tersimpan (menunggu verifikasi dosen).");
    }

    public function verifyLog(Request $request, GuidanceLog $log): RedirectResponse
    {
        $user = $request->user();
        if (! $user->isAdmin() && $log->thesis->supervisor_id !== $user->id) {
            abort(403);
        }

        $log->update([
            'verified_by_lecturer' => true,
            'verified_at' => now(),
        ]);

        return back()->with('status', "Logbook pertemuan ke-{$log->session_number} telah diverifikasi.");
    }

    public function storeThesis(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'student_id' => ['required', 'exists:users,id', 'unique:theses,student_id'],
            'supervisor_id' => ['required', 'exists:users,id'],
            'title' => ['required', 'string', 'max:255'],
            'topic_area' => ['required', 'string', 'max:100'],
            'academic_year' => ['required', 'string', 'max:20'],
        ]);

        $thesis = Thesis::create([
            ...$data,
            'status' => 'proposal',
            'progress_percent' => 0,
        ]);

        foreach ([
            ['PROPOSAL', 'Proposal Skripsi (Sempro)', 1],
            ['BAB_1', 'Bab I: Pendahuluan', 2],
            ['BAB_2', 'Bab II: Tinjauan Pustaka & Landasan Teori', 3],
            ['BAB_3', 'Bab III: Analisis & Perancangan Sistem', 4],
            ['BAB_4', 'Bab IV: Implementasi & Pengujian', 5],
            ['BAB_5', 'Bab V: Kesimpulan & Saran', 6],
            ['SIDANG', 'Kelengkapan Sidang Akhir', 7],
        ] as [$code, $name, $order]) {
            ThesisChapter::create([
                'thesis_id' => $thesis->id,
                'chapter_code' => $code,
                'chapter_name' => $name,
                'order_index' => $order,
                'status' => 'belum',
            ]);
        }

        return back()->with('status', 'Plotting skripsi mahasiswa baru berhasil ditambahkan.');
    }
}
