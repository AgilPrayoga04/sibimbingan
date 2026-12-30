<?php

namespace App\Http\Controllers;

use App\Models\GuidanceLog;
use App\Models\GuidanceSchedule;
use App\Models\Thesis;
use App\Models\ThesisChapter;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        if ($user->isMahasiswa()) {
            $thesis = Thesis::with([
                'supervisor',
                'chapters.revisions.author',
                'schedules',
                'logs.chapter',
            ])->where('student_id', $user->id)->first();

            return view('dashboard.mahasiswa', compact('user', 'thesis'));
        }

        if ($user->isDosen()) {
            $theses = Thesis::with([
                'student',
                'chapters.revisions.author',
                'schedules',
                'logs.chapter',
            ])->where('supervisor_id', $user->id)->get();

            $pendingSchedules = GuidanceSchedule::with(['student', 'thesis'])
                ->where('supervisor_id', $user->id)
                ->where('status', 'menunggu')
                ->orderBy('scheduled_at')
                ->get();

            $unverifiedLogs = GuidanceLog::with(['thesis.student', 'chapter'])
                ->whereHas('thesis', fn ($q) => $q->where('supervisor_id', $user->id))
                ->where('verified_by_lecturer', false)
                ->latest('meeting_date')
                ->get();

            return view('dashboard.dosen', compact('user', 'theses', 'pendingSchedules', 'unverifiedLogs'));
        }

        // Admin Prodi
        $theses = Thesis::with(['student', 'supervisor', 'chapters', 'logs'])->latest()->get();
        $lecturers = User::where('role', 'dosen')->orderBy('name')->get();
        $unassignedStudents = User::where('role', 'mahasiswa')
            ->whereDoesntHave('thesis')
            ->orderBy('name')
            ->get();

        $stats = [
            'total_theses' => $theses->count(),
            'avg_progress' => $theses->count() ? (int) round($theses->avg('progress_percent')) : 0,
            'verified_logs' => GuidanceLog::where('verified_by_lecturer', true)->count(),
            'ready_defense' => $theses->where('status', 'siap_sidang')->count(),
        ];

        return view('dashboard.admin', compact('user', 'theses', 'lecturers', 'unassignedStudents', 'stats'));
    }

    public function printLogbook(Request $request, Thesis $thesis): View
    {
        $user = $request->user();
        if (
            $user->isMahasiswa() && $thesis->student_id !== $user->id
            || $user->isDosen() && $thesis->supervisor_id !== $user->id
        ) {
            abort(403);
        }

        $thesis->load(['student', 'supervisor', 'chapters', 'logs.chapter']);

        return view('logbook.print', compact('thesis'));
    }

    public function previewChapter(Request $request, ThesisChapter $chapter): View
    {
        $thesis = $chapter->thesis;
        $user = $request->user();
        if (
            ($user->isMahasiswa() && $thesis->student_id !== $user->id)
            || ($user->isDosen() && $thesis->supervisor_id !== $user->id)
        ) {
            abort(403);
        }

        $chapter->load(['thesis.student', 'thesis.supervisor', 'revisions.author']);

        return view('chapters.preview', compact('chapter'));
    }
}
