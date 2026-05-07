<?php

namespace App\Http\Controllers;

use App\Models\AttendanceRecord;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Http\Response;
use Barryvdh\DomPDF\Facade\Pdf as PDFFacade;

class AdminController extends Controller
{
    public function login(): View|RedirectResponse
    {
        if (session('admin_authenticated') === true) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function authenticate(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $adminUsername = config('admin.username');
        $adminPassword = config('admin.password');

        if ($credentials['username'] !== $adminUsername || $credentials['password'] !== $adminPassword) {
            return back()
                ->withErrors(['username' => 'Username atau kata sandi admin salah.'])
                ->onlyInput('username');
        }

        $request->session()->put('admin_authenticated', true);
        $request->session()->put('admin_username', $credentials['username']);
        $request->session()->regenerate();

        return redirect()->route('admin.dashboard')->with('success', 'Berhasil masuk ke dashboard admin.');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget(['admin_authenticated', 'admin_username']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'Anda sudah keluar dari dashboard admin.');
    }

    public function dashboard(Request $request): View|RedirectResponse
    {
        if (session('admin_authenticated') !== true) {
            return redirect()->route('admin.login');
        }

        $records = AttendanceRecord::query()
            ->orderBy('student_class')
            ->orderByDesc('created_at')
            ->get()
            ->groupBy('student_class');

        $summary = [
            'total' => AttendanceRecord::count(),
            'pending' => AttendanceRecord::where('status', 'pending')->count(),
            'verified' => AttendanceRecord::where('status', 'verified')->count(),
            'rejected' => AttendanceRecord::where('status', 'rejected')->count(),
        ];

        return view('admin.dashboard', [
            'records' => $records,
            'summary' => $summary,
        ]);
    }

    public function edit(AttendanceRecord $attendanceRecord): View|RedirectResponse
    {
        if (session('admin_authenticated') !== true) {
            return redirect()->route('admin.login');
        }

        return view('admin.edit', [
            'record' => $attendanceRecord,
        ]);
    }

    public function update(Request $request, AttendanceRecord $attendanceRecord): RedirectResponse
    {
        if (session('admin_authenticated') !== true) {
            return redirect()->route('admin.login');
        }

        $validated = $request->validate([
            'student_name' => ['required', 'string', 'max:120'],
            'student_class' => ['required', 'string', 'max:120'],
            'mosque_name' => ['required', 'string', 'max:150'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'notes' => ['nullable', 'string', 'max:500'],
            'status' => ['required', 'in:pending,verified,rejected'],
        ]);

        $attendanceRecord->fill($validated);
        $attendanceRecord->verified_at = $validated['status'] === 'verified' ? Carbon::now() : null;
        $attendanceRecord->save();

        return redirect()->route('admin.dashboard')->with('success', 'Data absensi berhasil diperbarui.');
    }

    public function export(): StreamedResponse|RedirectResponse
    {
        if (session('admin_authenticated') !== true) {
            return redirect()->route('admin.login');
        }

        $records = AttendanceRecord::query()
            ->orderBy('student_class')
            ->orderBy('student_name')
            ->get();

        $fileName = 'data-absensi-subuh-'.now()->format('Ymd_His').'.csv';

        return response()->streamDownload(function () use ($records) {
            $handle = fopen('php://output', 'w');

            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, [
                'Nama Siswa',
                'Kelas',
                'Masjid',
                'Latitude',
                'Longitude',
                'Status',
                'Catatan',
                'Foto',
                'Dibuat Pada',
            ]);

            foreach ($records as $record) {
                fputcsv($handle, [
                    $record->student_name,
                    $record->student_class,
                    $record->mosque_name,
                    $record->latitude,
                    $record->longitude,
                    $record->status,
                    $record->notes,
                    asset($record->photo_path),
                    $record->created_at?->format('d-m-Y H:i:s'),
                ]);
            }

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function exportPdf(): Response|RedirectResponse
    {
        if (session('admin_authenticated') !== true) {
            return redirect()->route('admin.login');
        }

        $records = AttendanceRecord::query()
            ->orderBy('student_class')
            ->orderBy('student_name')
            ->get();

        $fileName = 'data-absensi-subuh-'.now()->format('Ymd_His').'.pdf';

        $viewData = ['records' => $records];

        // Preferred: use barryvdh/laravel-dompdf if installed (PDF facade)
        try {
            if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
                $pdf = PDFFacade::loadView('admin.export_pdf', $viewData)->setPaper('a4', 'portrait');
                return $pdf->download($fileName);
            }

            // Fallback: use dompdf/dompdf directly if available
            if (class_exists(\Dompdf\Dompdf::class)) {
                $html = view('admin.export_pdf', $viewData)->render();
                $dompdf = new \Dompdf\Dompdf(['isRemoteEnabled' => true]);
                $dompdf->loadHtml($html);
                $dompdf->setPaper('A4', 'portrait');
                $dompdf->render();

                return response($dompdf->output(), 200, [
                    'Content-Type' => 'application/pdf',
                    'Content-Disposition' => 'attachment; filename="'.$fileName.'"',
                ]);
            }
        } catch (\Throwable $e) {
            // continue to fallback below
        }

        // If no PDF library is available, redirect back with instruction
        return redirect()->route('admin.dashboard')->with('success', 'Ekspor PDF gagal: paket PDF belum terinstal. Jalankan `composer require barryvdh/laravel-dompdf` lalu coba lagi.');
    }

    public function updateStatus(Request $request, AttendanceRecord $attendanceRecord): RedirectResponse
    {
        if (session('admin_authenticated') !== true) {
            return redirect()->route('admin.login');
        }

        $validated = $request->validate([
            'status' => ['required', 'in:pending,verified,rejected'],
        ]);

        $attendanceRecord->status = $validated['status'];
        $attendanceRecord->verified_at = $validated['status'] === 'verified' ? Carbon::now() : null;
        $attendanceRecord->save();

        return redirect()->route('admin.dashboard')->with('success', 'Status data berhasil diperbarui.');
    }

    public function destroy(Request $request, AttendanceRecord $attendanceRecord): RedirectResponse
    {
        if (session('admin_authenticated') !== true) {
            return redirect()->route('admin.login');
        }

        $photoPath = public_path($attendanceRecord->photo_path);

        if (is_file($photoPath)) {
            @unlink($photoPath);
        }

        $attendanceRecord->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Data absensi berhasil dihapus.');
    }
}
