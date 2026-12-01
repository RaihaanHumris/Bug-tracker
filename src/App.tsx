import { CheckCircle2, Database, FileSpreadsheet, FolderTree, ShieldCheck, Terminal } from 'lucide-react';

const PROJECT_MODULES = [
  {
    title: 'Database Migrations & Seeder',
    path: 'database/migrations/ & database/seeders/DatabaseSeeder.php',
    details: 'Tabel users (role enum), projects, bug_reports (kode otomatis BUG-001), dan activity_logs beserta 2 akun demo, 3 proyek, dan 9 bug realistis.',
  },
  {
    title: 'Eloquent Models & Relations',
    path: 'app/Models/{User,Project,BugReport,ActivityLog}.php',
    details: 'Relasi lengkap hasMany/belongsTo serta generator otomatis kode BUG-XXX pada model BugReport.',
  },
  {
    title: 'Multi-Role RBAC Middleware',
    path: 'app/Http/Middleware/RoleMiddleware.php & routes/web.php',
    details: 'Pemisahan hak akses penuh Admin (CRUD User, Proyek, Hapus Bug, Ekspor) dan Staff (Buat Bug, Upload Screenshot, Ubah Status).',
  },
  {
    title: 'Controllers & Upload Validation',
    path: 'app/Http/Controllers/{Auth,Dashboard,Project,BugReport,User,Report}Controller.php',
    details: 'Validasi upload screenshot JPG/PNG maks. 2MB ke public storage serta pencatatan otomatis activity_logs saat status berubah.',
  },
  {
    title: 'Export PDF (DomPDF) & Excel (Maatwebsite)',
    path: 'app/Exports/BugReportsExport.php & resources/views/reports/pdf.blade.php',
    details: 'Dokumen PDF formal dengan kop instansi dan area tanda tangan serta ekspor spreadsheet .xlsx terstruktur.',
  },
  {
    title: 'Blade Views (Clean White Utility)',
    path: 'resources/views/{layouts,auth,bugs,projects,users,reports}/',
    details: 'Seluruh tampilan Blade mengikuti DESIGN.md: dominan putih #FFFFFF, border 1px #E2E8F0, sidebar 240px + drawer mobile, dan stacked card mobile.',
  },
];

export default function App() {
  return (
    <div className="min-h-screen bg-white text-[#0F172A]">
      <header className="border-b border-[#E2E8F0] bg-white">
        <div className="mx-auto flex h-16 max-w-5xl items-center justify-between px-6">
          <div className="flex items-center gap-2.5">
            <span className="flex h-8 w-8 items-center justify-center rounded-md bg-[#0F172A] font-mono text-xs font-semibold text-white">
              QA
            </span>
            <span className="text-sm font-semibold tracking-[-0.01em] text-[#0F172A]">
              QA Bug Tracker — Laravel 13
            </span>
          </div>
          <span className="font-mono text-xs text-[#475569]">PHP 8.3+ · Blade · MySQL</span>
        </div>
      </header>

      <main className="mx-auto max-w-5xl px-6 py-10 space-y-8">
        <section className="rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] p-6">
          <div className="flex items-start gap-3">
            <CheckCircle2 className="mt-0.5 h-5 w-5 shrink-0 text-[#047857]" />
            <div>
              <h1 className="text-xl font-semibold tracking-[-0.02em] text-[#0F172A]">
                Seluruh Proyek Telah Disusun Penuh dalam Struktur Laravel 13
              </h1>
              <p className="mt-1.5 text-sm leading-relaxed text-[#475569]">
                Semua file aplikasi berada langsung di root proyek Laravel tanpa server Node.js/Express
                tambahan. Karena runtime preview AI Studio tidak memiliki binary PHP/MySQL, jalankan
                proyek ini secara lokal di <strong>Laragon</strong>, <strong>XAMPP</strong>, atau{' '}
                <strong>Laravel Herd</strong> dengan perintah di bawah ini.
              </p>
            </div>
          </div>
        </section>

        <section className="grid grid-cols-1 gap-4 md:grid-cols-2">
          <div className="rounded-lg border border-[#E2E8F0] bg-white p-5 space-y-3">
            <div className="flex items-center gap-2 text-sm font-semibold text-[#0F172A]">
              <Terminal className="h-4 w-4 text-[#2563EB]" />
              <span>Langkah Menjalankan di Lokal</span>
            </div>
            <pre className="overflow-x-auto rounded-md border border-[#E2E8F0] bg-[#F8FAFC] p-4 font-mono text-xs leading-relaxed text-[#0F172A]">
{`composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan storage:link
php artisan migrate:fresh --seed
php artisan serve`}
            </pre>
          </div>

          <div className="rounded-lg border border-[#E2E8F0] bg-white p-5 space-y-4">
            <div className="flex items-center gap-2 text-sm font-semibold text-[#0F172A]">
              <ShieldCheck className="h-4 w-4 text-[#047857]" />
              <span>Akun Demo Seeder (Siap Sidang PKL)</span>
            </div>
            <div className="space-y-2.5 text-xs">
              <div className="rounded-md border border-[#E2E8F0] bg-[#F8FAFC] p-3">
                <div className="font-semibold text-[#0F172A]">Admin (Lead QA / PM)</div>
                <div className="mt-1 font-mono text-[#475569]">
                  Email: admin@qa.test &nbsp;|&nbsp; Password: password
                </div>
              </div>
              <div className="rounded-md border border-[#E2E8F0] bg-[#F8FAFC] p-3">
                <div className="font-semibold text-[#0F172A]">Staff (QA Tester / Implementator)</div>
                <div className="mt-1 font-mono text-[#475569]">
                  Email: tester@qa.test &nbsp;|&nbsp; Password: password
                </div>
              </div>
            </div>
            <div className="flex items-center gap-4 pt-1 text-xs text-[#475569]">
              <span className="inline-flex items-center gap-1.5">
                <Database className="h-3.5 w-3.5 text-[#64748B]" /> MySQL + 3 Proyek + 9 Bug
              </span>
              <span className="inline-flex items-center gap-1.5">
                <FileSpreadsheet className="h-3.5 w-3.5 text-[#64748B]" /> DomPDF + Excel
              </span>
            </div>
          </div>
        </section>

        <section className="space-y-4">
          <div className="flex items-center gap-2">
            <FolderTree className="h-4 w-4 text-[#64748B]" />
            <h2 className="text-base font-semibold text-[#0F172A]">Modul Laravel yang Tersedia</h2>
          </div>

          <div className="overflow-hidden rounded-lg border border-[#E2E8F0] bg-white divide-y divide-[#E2E8F0]">
            {PROJECT_MODULES.map((mod) => (
              <div key={mod.title} className="p-4 sm:px-5">
                <div className="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                  <h3 className="text-sm font-semibold text-[#0F172A]">{mod.title}</h3>
                  <span className="font-mono text-xs text-[#2563EB]">{mod.path}</span>
                </div>
                <p className="mt-1 text-xs leading-relaxed text-[#475569]">{mod.details}</p>
              </div>
            ))}
          </div>
        </section>
      </main>
    </div>
  );
}
