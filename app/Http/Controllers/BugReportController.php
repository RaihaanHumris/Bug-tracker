<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\BugReport;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BugReportController extends Controller
{
    public function index(Request $request): View
    {
        $query = BugReport::with(['project', 'reporter']);

        if ($search = trim((string) $request->query('search'))) {
            $query->where(function ($q) use ($search): void {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('bug_code', 'like', "%{$search}%");
            });
        }

        if ($projectId = $request->query('project_id')) {
            $query->where('project_id', $projectId);
        }

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        if ($severity = $request->query('severity')) {
            $query->where('severity', $severity);
        }

        $bugs = $query->orderByDesc('reported_at')->orderByDesc('id')->paginate(12)->withQueryString();
        $projects = Project::orderBy('name')->get();

        return view('bugs.index', compact('bugs', 'projects'));
    }

    public function create(): View
    {
        $projects = Project::orderBy('name')->get();
        return view('bugs.create', compact('projects'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'project_id' => ['required', 'exists:projects,id'],
            'title' => ['required', 'string', 'max:220'],
            'description' => ['required', 'string'],
            'steps_to_reproduce' => ['required', 'string'],
            'severity' => ['required', 'in:low,medium,high'],
            'status' => ['required', 'in:open,on_progress,fixed'],
            'reported_at' => ['required', 'date'],
            'screenshot' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $screenshotPath = null;
        if ($request->hasFile('screenshot')) {
            $screenshotPath = $request->file('screenshot')->store('screenshots', 'public');
        }

        $bug = DB::transaction(function () use ($validated, $screenshotPath, $request): BugReport {
            $created = BugReport::create([
                'project_id' => $validated['project_id'],
                'user_id' => $request->user()->id,
                'title' => $validated['title'],
                'description' => $validated['description'],
                'steps_to_reproduce' => $validated['steps_to_reproduce'],
                'severity' => $validated['severity'],
                'status' => $validated['status'],
                'screenshot_path' => $screenshotPath,
                'reported_at' => $validated['reported_at'],
            ]);

            ActivityLog::create([
                'bug_report_id' => $created->id,
                'user_id' => $request->user()->id,
                'action_note' => 'Membuat laporan bug baru (' . $created->bug_code . ') dengan status ' . BugReport::statusLabel($created->status) . '.',
                'created_at' => now(),
            ]);

            return $created;
        });

        return redirect()
            ->route('bugs.show', $bug)
            ->with('success', "Laporan {$bug->bug_code} berhasil disimpan.");
    }

    public function show(BugReport $bug): View
    {
        $bug->load(['project', 'reporter', 'activityLogs.user']);
        return view('bugs.show', compact('bug'));
    }

    public function edit(Request $request, BugReport $bug): View
    {
        if (! $request->user()->isAdmin() && $bug->user_id !== $request->user()->id) {
            abort(403, 'Anda hanya dapat mengedit laporan bug yang Anda buat sendiri.');
        }

        $projects = Project::orderBy('name')->get();
        return view('bugs.edit', compact('bug', 'projects'));
    }

    public function update(Request $request, BugReport $bug): RedirectResponse
    {
        if (! $request->user()->isAdmin() && $bug->user_id !== $request->user()->id) {
            abort(403, 'Anda hanya dapat mengedit laporan bug yang Anda buat sendiri.');
        }

        $validated = $request->validate([
            'project_id' => ['required', 'exists:projects,id'],
            'title' => ['required', 'string', 'max:220'],
            'description' => ['required', 'string'],
            'steps_to_reproduce' => ['required', 'string'],
            'severity' => ['required', 'in:low,medium,high'],
            'status' => ['required', 'in:open,on_progress,fixed'],
            'reported_at' => ['required', 'date'],
            'screenshot' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'remove_screenshot' => ['nullable', 'boolean'],
        ]);

        $oldStatus = $bug->status;

        if ($request->hasFile('screenshot')) {
            if ($bug->screenshot_path) {
                Storage::disk('public')->delete($bug->screenshot_path);
            }
            $validated['screenshot_path'] = $request->file('screenshot')->store('screenshots', 'public');
        } elseif ($request->boolean('remove_screenshot') && $bug->screenshot_path) {
            Storage::disk('public')->delete($bug->screenshot_path);
            $validated['screenshot_path'] = null;
        }
        unset($validated['screenshot'], $validated['remove_screenshot']);

        DB::transaction(function () use ($bug, $validated, $oldStatus, $request): void {
            $bug->update($validated);

            $note = $oldStatus !== $bug->status
                ? 'Mengubah status dari ' . BugReport::statusLabel($oldStatus) . ' ke ' . BugReport::statusLabel($bug->status)
                : 'Memperbarui informasi detail laporan bug.';

            ActivityLog::create([
                'bug_report_id' => $bug->id,
                'user_id' => $request->user()->id,
                'action_note' => $note,
                'created_at' => now(),
            ]);
        });

        return redirect()
            ->route('bugs.show', $bug)
            ->with('success', "Laporan {$bug->bug_code} berhasil diperbarui.");
    }

    public function updateStatus(Request $request, BugReport $bug): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:open,on_progress,fixed'],
            'note' => ['nullable', 'string', 'max:300'],
        ]);

        $oldStatus = $bug->status;
        $newStatus = $validated['status'];

        DB::transaction(function () use ($bug, $oldStatus, $newStatus, $validated, $request): void {
            $bug->update(['status' => $newStatus]);

            $actionNote = $oldStatus !== $newStatus
                ? 'Mengubah status dari ' . BugReport::statusLabel($oldStatus) . ' ke ' . BugReport::statusLabel($newStatus)
                : 'Menambahkan catatan progres.';

            if (! empty($validated['note'])) {
                $actionNote .= ' — ' . trim($validated['note']);
            }

            ActivityLog::create([
                'bug_report_id' => $bug->id,
                'user_id' => $request->user()->id,
                'action_note' => $actionNote,
                'created_at' => now(),
            ]);
        });

        return redirect()
            ->route('bugs.show', $bug)
            ->with('success', 'Status laporan bug berhasil diperbarui.');
    }

    public function destroy(BugReport $bug): RedirectResponse
    {
        if ($bug->screenshot_path) {
            Storage::disk('public')->delete($bug->screenshot_path);
        }
        $bug->delete();

        return redirect()
            ->route('bugs.index')
            ->with('success', 'Laporan bug berhasil dihapus.');
    }
}
