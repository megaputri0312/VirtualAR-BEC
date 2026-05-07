<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Course;
use App\Models\Period;
use App\Models\Transport;
use App\Models\Registration;
use App\Models\RegistrationComment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_applicants' => Registration::where('status', 'pending')->count(),
            'pending_verifications' => Registration::where('status', 'pending')->count(),
            'pending_payments' => Registration::where('payment_status', 'pending_validation')->count(),
            'waiting_payments' => Registration::where('status', 'verified')->where('payment_status', 'unpaid')->count(),
            'total_programs' => Course::count(),
        ];
        return view('admin.dashboard', compact('stats'));
    }

    public function pendaftar()
    {
        $applicants = Registration::with(['user', 'course', 'period', 'transport'])->latest()->get();
        return view('admin.pendaftar.index', compact('applicants'));
    }

    public function showPendaftar($id)
    {
        $applicant = Registration::with(['user.studentDetail', 'course', 'period', 'transport'])->findOrFail($id);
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
        $transports = Transport::all();
        $banks = \App\Models\Bank::all();
        return view('admin.kelola_data', compact('courses', 'periods', 'transports', 'banks'));
    }

    public function storeCourse(Request $request)
    {
        $request->validate(['name' => 'required', 'price' => 'required|numeric']);
        Course::create($request->all());
        return back()->with('success', 'Kursus berhasil ditambahkan.');
    }

    public function destroyCourse($id)
    {
        $course = Course::findOrFail($id);
        $course->delete();
        return back()->with('success', 'Kursus berhasil dihapus.');
    }

    public function storePeriod(Request $request)
    {
        $request->validate(['name' => 'required', 'start_date' => 'required|date']);
        Period::create($request->all());
        return back()->with('success', 'Periode berhasil ditambahkan.');
    }

    public function destroyPeriod($id)
    {
        $period = Period::findOrFail($id);
        $period->delete();
        return back()->with('success', 'Periode berhasil dihapus.');
    }

    public function storeTransport(Request $request)
    {
        $request->validate(['name' => 'required', 'price' => 'required|numeric']);
        Transport::create($request->all());
        return back()->with('success', 'Transport berhasil ditambahkan.');
    }

    public function destroyTransport($id)
    {
        $transport = Transport::findOrFail($id);
        $transport->delete();
        return back()->with('success', 'Transport berhasil dihapus.');
    }

    public function storeBank(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'number' => 'required',
            'owner' => 'required'
        ]);
        
        $data = $request->all();
        $data['status'] = 'active'; // Default active

        \App\Models\Bank::create($data);
        return back()->with('success', 'Rekening Bank berhasil ditambahkan.');
    }

    public function destroyBank($id)
    {
        $bank = \App\Models\Bank::findOrFail($id);
        $bank->delete();
        return back()->with('success', 'Rekening Bank berhasil dihapus.');
    }
}
