<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Course;
use App\Models\Period;
use App\Models\StudentDetail;
use App\Models\Registration;
use App\Models\RegistrationComment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdmissionController extends Controller
{
    // ================= AUTH =================

    public function showRegister()
    {
        return view('admission.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'student',
            'Status' => 'Aktif',
        ]);

        Auth::login($user);

        return redirect()->route('dashboard');
    }

    public function showLogin()
    {
        return view('admission.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return Auth::user()->role === 'admin'
                ? redirect()->route('admin.dashboard')
                : redirect()->route('dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    // ================= DASHBOARD =================

    public function dashboard()
    {
        $user = Auth::user();

        $registration = Registration::with(['course', 'period'])
            ->where('user_id', $user->id)
            ->latest()
            ->first();

        $banks = DB::table('banks')->where('status', 'active')->get();
        return view('admission.dashboard', compact('user', 'registration', 'banks'));
    }

    // ================= DATA DIRI =================

    public function showIsiData()
    {
        $detail = StudentDetail::where('user_id', Auth::id())->first();

        return view('admission.isi_data', compact('detail'));
    }

    public function storeIsiData(Request $request)
    {
        $request->validate([
            'phone' => 'required',
            'address' => 'required',
            'gender' => 'required',
            'birth_date' => 'required|date',
        ]);

        StudentDetail::updateOrCreate(
            ['user_id' => Auth::id()],
            $request->only(['phone', 'address', 'gender', 'birth_date'])
        );

        return redirect()->route('pilih_course')
            ->with('success', 'Data profil berhasil disimpan.');
    }

    // ================= PILIH KURSUS =================

    public function showPilihCourse()
    {
        $courses = Course::all();
        $periods = Period::all();
        $features = DB::table('course_features')->where('status', 'active')->get()->groupBy('course_id');

        return view('admission.pilih_course', compact('courses', 'periods', 'features'));
    }

    public function storePilihCourse(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'period_id' => 'required|exists:periods,id',
        ]);

        Registration::updateOrCreate(
            ['user_id' => Auth::id(), 'status' => 'pending'],
            [
                'course_id' => $request->course_id,
                'period_id' => $request->period_id,
                'payment_status' => 'unpaid',
            ]
        );

        return redirect()->route('upload_bayar')
            ->with('success', 'Kursus berhasil dipilih.');
    }

    // ================= UPLOAD PEMBAYARAN =================

    public function showUploadBayar()
    {
        $registration = Registration::where('user_id', Auth::id())->latest()->first();

        $banks = DB::table('banks')->where('status', 'active')->get();
        return view('admission.upload_bayar', compact('registration', 'banks'));
    }

    public function storeUploadBayar(Request $request)
    {
        $request->validate([
            'payment_proof' => 'required|image|max:2048',
        ]);

        $registration = Registration::where('user_id', Auth::id())->latest()->first();

        if (!$registration) {
            return back()->with('error', 'Data pendaftaran tidak ditemukan.');
        }

        if ($request->hasFile('payment_proof')) {
            $path = $request->file('payment_proof')->store('payments', 'public');

            $registration->update([
                'payment_proof' => $path,
                'payment_status' => 'pending_validation',
            ]);
        }

        return redirect()->route('lihat_status')
            ->with('success', 'Bukti pembayaran berhasil diunggah.');
    }

    // ================= STATUS =================

    public function lihatStatus()
    {
        $registration = Registration::with(['course', 'period'])
            ->where('user_id', Auth::id())
            ->latest()
            ->first();

        // ✅ FIX: hindari error jika null
        $comments = $registration
            ? RegistrationComment::where('registration_id', $registration->id)->get()
            : collect();

        return view('admission.lihat_status', compact('registration', 'comments'));
    }

    // ================= KOMENTAR =================

    public function storeKomentar(Request $request)
    {
        $request->validate([
            'comment' => 'required',
        ]);

        $registration = Registration::where('user_id', Auth::id())->latest()->first();

        if (!$registration) {
            return back()->with('error', 'Data pendaftaran tidak ditemukan.');
        }

        RegistrationComment::create([
            'registration_id' => $registration->id,
            'user_id' => Auth::id(),
            'comment' => $request->comment,
        ]);

        return back()->with('success', 'Komentar berhasil ditambahkan.');
    }
}