<?php

namespace App\Http\Controllers;

use App\Exports\BugReportsExport;
use App\Models\BugReport;
use App\Models\Project;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

class ReportController extends Controller
{
    private function buildFilteredQuery(Request $request): Builder
    {
        $query = BugReport::with(['project', 'reporter']);

        if ($start = $request->query('start_date')) {
            $query->whereDate('reported_at', '>=', $start);
        }

        if ($end = $request->query('end_date')) {
            $query->whereDate('reported_at', '<=', $end);
        }

        if ($projectId = $request->query('project_id')) {
            $query->where('project_id', $projectId);
        }

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        return $query->orderByDesc('reported_at')->orderByDesc('id');
    }

    public function index(Request $request): View
    {
        $bugs = $this->buildFilteredQuery($request)->get();
        $projects = Project::orderBy('name')->get();

        $summary = [
            'total' => $bugs->count(),
            'open' => $bugs->where('status', 'open')->count(),
            'on_progress' => $bugs->where('status', 'on_progress')->count(),
            'fixed' => $bugs->where('status', 'fixed')->count(),
        ];

        return view('reports.index', compact('bugs', 'projects', 'summary'));
    }

    public function exportPdf(Request $request): Response
    {
        $bugs = $this->buildFilteredQuery($request)->get();

        $meta = [
            'company_name' => $request->query('company_name', 'PT Solusi Digital Nusantara'),
            'department' => $request->query('department', 'Divisi Quality Assurance & Implementasi Sistem'),
            'address' => $request->query('address', 'Jl. Telekomunikasi No. 12, Bandung 40257 • Telp. (022) 756-4108'),
            'city' => $request->query('city', 'Bandung'),
            'signer_name' => $request->query('signer_name', $request->user()->name),
            'signer_title' => $request->query('signer_title', 'Lead QA / Pembimbing Lapangan'),
            'printed_at' => now()->translatedFormat('d F Y'),
            'start_date' => $request->query('start_date'),
            'end_date' => $request->query('end_date'),
        ];

        $pdf = Pdf::loadView('reports.pdf', compact('bugs', 'meta'))
            ->setPaper('a4', 'portrait');

        $filename = 'laporan-bug-qa-' . now()->format('Y-m-d') . '.pdf';
        return $pdf->download($filename);
    }

    public function exportExcel(Request $request): BinaryFileResponse
    {
        $bugs = $this->buildFilteredQuery($request)->get();
        $filename = 'laporan-bug-qa-' . now()->format('Y-m-d') . '.xlsx';

        return Excel::download(new BugReportsExport($bugs), $filename);
    }
}
