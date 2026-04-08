<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Course;
use App\Models\Period;
use App\Models\Registration;
use App\Models\RegistrationComment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_applicants' => User::where('role', 'student')->count(),
            'pending_verifications' => Registration::where('status', 'pending')->count(),
            'pending_payments' => Registration::where('payment_status', 'pending_validation')->count(),
            'total_courses' => Course::count(),
        ];
        return view('admin.dashboard', compact('stats'));
    }

    public function pendaftar()
    {
        $applicants = Registration::with(['user', 'course', 'period'])->latest()->get();
        return view('admin.pendaftar.index', compact('applicants'));
    }

    public function showPendaftar($id)
    {
        $applicant = Registration::with(['user.studentDetail', 'course', 'period'])->findOrFail($id);
        $comments = RegistrationComment::with('user')->where('registration_id', $id)->get();
        return view('admin.pendaftar.show', compact('applicant', 'comments'));
    }

    public function verify($id, Request $request)
    {
        $registration = Registration::findOrFail($id);
        $registration->update(['status' => 'verified']);
        return back()->with('success', 'Pendaftaran berhasil diverifikasi.');
    }

    public function validatePayment($id, Request $request)
    {
        $registration = Registration::findOrFail($id);
        $registration->update(['payment_status' => 'paid', 'status' => 'completed']);
        return back()->with('success', 'Pembayaran berhasil divalidasi.');
    }

    public function kelolaData()
    {
        $courses = Course::all();
        $periods = Period::all();
        return view('admin.kelola_data', compact('courses', 'periods'));
    }

    public function storeCourse(Request $request)
    {
        $request->validate(['name' => 'required', 'price' => 'required|numeric']);
        Course::create($request->all());
        return back()->with('success', 'Kursus berhasil ditambahkan.');
    }

    public function storePeriod(Request $request)
    {
        $request->validate(['name' => 'required', 'start_date' => 'required|date']);
        Period::create($request->all());
        return back()->with('success', 'Periode berhasil ditambahkan.');
    }
}
