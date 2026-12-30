<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\GuidanceLog;
use App\Models\GuidanceSchedule;
use App\Models\Revision;
use App\Models\Thesis;
use App\Models\ThesisChapter;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class GuidanceApiController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $data['email'])->first();
        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return response()->json(['message' => 'Kredensial tidak valid.'], 401);
        }

        $token = $user->issueApiToken();

        return response()->json([
            'token_type' => 'Bearer',
            'access_token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'nim_nidn' => $user->nim_nidn,
                'program_study' => $user->program_study,
            ],
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        return response()->json(['data' => $request->user()]);
    }

    public function theses(Request $request): JsonResponse
    {
        $user = $request->user();
        $query = Thesis::with(['student:id,name,nim_nidn,email', 'supervisor:id,name,nim_nidn,email'])
            ->withCount(['chapters', 'logs']);

        if ($user->isMahasiswa()) {
            $query->where('student_id', $user->id);
        } elseif ($user->isDosen()) {
            $query->where('supervisor_id', $user->id);
        }

        return response()->json([
            'meta' => ['role' => $user->role],
            'data' => $query->latest()->get(),
        ]);
    }

    public function showThesis(Request $request, Thesis $thesis): JsonResponse
    {
        $user = $request->user();
        if (
            ($user->isMahasiswa() && $thesis->student_id !== $user->id)
            || ($user->isDosen() && $thesis->supervisor_id !== $user->id)
        ) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $thesis->load([
            'student:id,name,nim_nidn,email',
            'supervisor:id,name,nim_nidn,email',
            'chapters.revisions.author:id,name,role',
            'schedules',
            'logs.chapter:id,chapter_code,chapter_name',
        ]);

        return response()->json(['data' => $thesis]);
    }

    public function createSchedule(Request $request, Thesis $thesis): JsonResponse
    {
        $user = $request->user();
        if ($user->isMahasiswa() && $thesis->student_id !== $user->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $data = $request->validate([
            'scheduled_at' => ['required', 'date'],
            'mode' => ['required', 'in:offline,online'],
            'location_or_link' => ['nullable', 'string', 'max:255'],
            'agenda' => ['required', 'string', 'max:255'],
        ]);

        $schedule = GuidanceSchedule::create([
            'thesis_id' => $thesis->id,
            'student_id' => $thesis->student_id,
            'supervisor_id' => $thesis->supervisor_id,
            'scheduled_at' => $data['scheduled_at'],
            'mode' => $data['mode'],
            'location_or_link' => $data['location_or_link'] ?? null,
            'agenda' => $data['agenda'],
            'status' => 'menunggu',
        ]);

        return response()->json(['message' => 'Jadwal bimbingan dibuat.', 'data' => $schedule], 201);
    }

    public function updateScheduleStatus(Request $request, GuidanceSchedule $schedule): JsonResponse
    {
        $user = $request->user();
        if (! $user->isAdmin() && $schedule->supervisor_id !== $user->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $data = $request->validate([
            'status' => ['required', 'in:disetujui,ditolak,selesai'],
            'lecturer_note' => ['nullable', 'string', 'max:500'],
        ]);

        $schedule->update($data);

        return response()->json(['message' => 'Status jadwal diperbarui.', 'data' => $schedule]);
    }

    public function createLog(Request $request, Thesis $thesis): JsonResponse
    {
        $user = $request->user();
        if ($user->isMahasiswa() && $thesis->student_id !== $user->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $data = $request->validate([
            'chapter_id' => ['nullable', 'exists:thesis_chapters,id'],
            'meeting_date' => ['required', 'date'],
            'discussion_summary' => ['required', 'string', 'max:1000'],
            'action_items' => ['nullable', 'string', 'max:600'],
        ]);

        $nextSession = ((int) $thesis->logs()->max('session_number')) + 1;

        $log = GuidanceLog::create([
            'thesis_id' => $thesis->id,
            'chapter_id' => $data['chapter_id'] ?? null,
            'session_number' => $nextSession,
            'meeting_date' => $data['meeting_date'],
            'discussion_summary' => $data['discussion_summary'],
            'action_items' => $data['action_items'] ?? null,
            'verified_by_lecturer' => false,
        ]);

        return response()->json(['message' => 'Logbook ditambahkan.', 'data' => $log], 201);
    }

    public function verifyLog(Request $request, GuidanceLog $log): JsonResponse
    {
        $user = $request->user();
        if (! $user->isAdmin() && $log->thesis->supervisor_id !== $user->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $log->update([
            'verified_by_lecturer' => true,
            'verified_at' => now(),
        ]);

        return response()->json(['message' => 'Logbook diverifikasi.', 'data' => $log]);
    }

    public function reviewChapter(Request $request, ThesisChapter $chapter): JsonResponse
    {
        $user = $request->user();
        $thesis = $chapter->thesis;
        if (! $user->isAdmin() && $thesis->supervisor_id !== $user->id) {
            return response()->json(['message' => 'Forbidden'], 403);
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

        $thesis->recalculateProgress();

        return response()->json([
            'message' => 'Review bab disimpan.',
            'data' => $chapter->fresh('revisions'),
            'thesis_progress_percent' => $thesis->fresh()->progress_percent,
        ]);
    }
}
