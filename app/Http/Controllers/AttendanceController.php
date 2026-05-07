<?php

namespace App\Http\Controllers;

use App\Models\AttendanceRecord;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function create(): View
    {
        return view('attendance');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'student_name' => ['required', 'string', 'max:120'],
            'student_class' => ['required', 'string', 'max:120'],
            'mosque_name' => ['required', 'string', 'max:150'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'photo' => ['required', 'image', 'max:4096'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $photo = $request->file('photo');
        $uploadDirectory = public_path('attendance-photos');

        if (! is_dir($uploadDirectory)) {
            mkdir($uploadDirectory, 0777, true);
        }

        $photoName = now()->format('YmdHis')
            .'-'.Str::slug($validated['student_name'])
            .'-'.Str::random(8)
            .'.'.$photo->getClientOriginalExtension();

        $photo->move($uploadDirectory, $photoName);

        AttendanceRecord::create([
            'student_name' => $validated['student_name'],
            'student_class' => $validated['student_class'],
            'mosque_name' => $validated['mosque_name'],
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'photo_path' => 'attendance-photos/'.$photoName,
            'notes' => $validated['notes'] ?? null,
            'status' => 'pending',
            'verified_at' => null,
        ]);

        return redirect()->route('attendance.form')->with('success', 'Absensi berhasil terkirim dan menunggu verifikasi admin.');
    }
}
