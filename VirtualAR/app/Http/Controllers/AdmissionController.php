<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Course;
use App\Models\Period;
use App\Models\StudentDetail;
use App\Models\Registration;
use App\Models\Transport;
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

        $registration = Registration::with(['course', 'period', 'transport'])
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
        $transports = Transport::where('status', 'active')->get();
        $features = DB::table('course_features')->where('status', 'active')->get()->groupBy('course_id');

        return view('admission.pilih_course', compact('courses', 'periods', 'features', 'transports'));
    }

    public function storePilihCourse(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'period_id' => 'required|exists:periods,id',
            'transport_id' => 'required|exists:transports,id',
        ]);

        Registration::updateOrCreate(
            ['user_id' => Auth::id(), 'status' => 'pending'],
            [
                'course_id' => $request->course_id,
                'period_id' => $request->period_id,
                'transport_id' => $request->transport_id,
                'payment_status' => 'unpaid',
            ]
        );

        return redirect()->route('upload_bayar')
            ->with('success', 'Kursus berhasil dipilih.');
    }

    public function destroyPilihCourse()
    {
        $registration = Registration::where('user_id', Auth::id())->latest()->first();
        if ($registration) {
            $registration->delete();
            return redirect()->route('dashboard')->with('success', 'Pilihan kursus berhasil dihapus/dibatalkan.');
        }
        return back()->with('error', 'Tidak ada data pendaftaran aktif yang bisa dihapus.');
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
        $registration = Registration::with(['course', 'period', 'transport'])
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

        // Automated Admin Reply Logic
        $lower = strtolower($request->comment);
        $reply = "";
        $admin = User::where('role', 'admin')->first();
        
        if ($admin) {
            $prefixes = [
                "Halo Kak!", "Siap Kak!", "Wah, terima kasih atas pertanyaannya.", 
                "Senang sekali Kakak tanya ini.", "Berikut infonya ya Kak:",
                "Terima kasih atas masukannya!", "Mari saya bantu jelaskan ya."
            ];
            $prefix = $prefixes[array_rand($prefixes)];

            if (str_contains($lower, 'daftar') || str_contains($lower, 'verifikasi') || str_contains($lower, 'cek') || str_contains($lower, 'sudah') || str_contains($lower, 'acc')) {
                $reply = "$prefix Pendaftaran Kakak sedang kami proses. Mohon ditunggu proses verifikasi dari tim Frontliner kami ya. Jangan lupa cek status pembayaran secara berkala! 👍";
            } else if (str_contains($lower, 'bayar') || str_contains($lower, 'lunas') || str_contains($lower, 'bukti') || str_contains($lower, 'uang') || str_contains($lower, 'transfer') || str_contains($lower, 'rekening')) {
                $reply = "$prefix Jika sudah mengunggah bukti pembayaran, tim keuangan kami akan memvalidasi dalam 1x24 jam. Pastikan nominal transfer sesuai dengan total biaya ya Kak! Rekening tujuan ada di halaman 'Upload Pembayaran'.";
            } else if (str_contains($lower, 'kelas') || str_contains($lower, 'mulai') || str_contains($lower, 'kapan') || str_contains($lower, 'belajar')) {
                $reply = "$prefix Kelas baru biasanya dimulai pada tanggal 10 dan 25 setiap bulannya. Pastikan Kakak sudah menyelesaikan administrasi sebelum tanggal tersebut ya!";
            } else if (str_contains($lower, 'bantuan') || str_contains($lower, 'tolong') || str_contains($lower, 'tanya') || str_contains($lower, 'cs') || str_contains($lower, 'wa') || str_contains($lower, 'admin')) {
                $reply = "$prefix Tentu Kak, ada yang bisa kami bantu lebih lanjut? Atau Kakak bisa hubungi CS WhatsApp kami untuk respon yang lebih cepat. Kami siap membantu 24/7!";
            } else if (str_contains($lower, 'asrama') || str_contains($lower, 'camp') || str_contains($lower, 'kamar') || str_contains($lower, 'tinggal')) {
                $reply = "$prefix Untuk fasilitas asrama sudah tersedia di BEC. Kakak akan mendapatkan fasilitas kamar yang nyaman dan lingkungan yang suportif untuk belajar bahasa Inggris.";
            } else if (str_contains($lower, 'makan') || str_contains($lower, 'fasilitas') || str_contains($lower, 'modul') || str_contains($lower, 'buku')) {
                $reply = "$prefix Seluruh fasilitas seperti modul, buku, dan akses ke Virtual Tour ini sudah termasuk dalam paket pendaftaran Kakak. Jadi tinggal fokus belajar saja!";
            } else if (str_contains($lower, 'makasih') || str_contains($lower, 'terima kasih') || str_contains($lower, 'thanks') || str_contains($lower, 'tq')) {
                $reply = "Sama-sama Kak! Senang bisa melayani Kakak. Semoga lancar ya proses pendaftarannya dan sampai jumpa di BEC! 🔥";
            } else {
                $reply = "Halo Kak! Pesan Kakak sudah kami terima. Admin akan segera meninjau dan memberikan info lebih lanjut. Ada lagi yang ingin ditanyakan terkait pendaftaran BEC?";
            }

            RegistrationComment::create([
                'registration_id' => $registration->id,
                'user_id' => $admin->id,
                'comment' => $reply,
            ]);
        }

        return back()->with('success', 'Komentar berhasil dikirim dan telah dibalas otomatis oleh Admin.');
    }
}