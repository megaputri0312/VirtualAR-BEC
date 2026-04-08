<?php

namespace App\Http\Controllers;

use App\Models\TutorialStat;
use App\Models\TutorialComment;
use Illuminate\Http\Request;

class TutorialController extends Controller
{
    public function getData()
    {
        $stats = TutorialStat::firstOrCreate(['id' => 1], ['views' => 0, 'likes' => 0]);
        $comments = TutorialComment::orderBy('created_at', 'asc')->get();

        return response()->json([
            'views' => $stats->views,
            'likes' => $stats->likes,
            'comments' => $comments
        ]);
    }

    public function incrementView()
    {
        $stats = TutorialStat::firstOrCreate(['id' => 1], ['views' => 0, 'likes' => 0]);
        $stats->increment('views');
        return response()->json(['success' => true, 'views' => $stats->views]);
    }

    public function toggleLike(Request $request)
    {
        $isLiked = $request->input('is_liked');
        $stats = TutorialStat::firstOrCreate(['id' => 1], ['views' => 0, 'likes' => 0]);
        
        if ($isLiked) {
            $stats->increment('likes');
        } else {
            if ($stats->likes > 0) {
                $stats->decrement('likes');
            }
        }

        return response()->json(['success' => true, 'likes' => $stats->likes]);
    }

    public function addComment(Request $request)
    {
        $request->validate([
            'comment_text' => 'required|string',
        ]);

        $userName = auth()->check() ? auth()->user()->name : 'Sobat Brilliant';
        
        $userComment = TutorialComment::create([
            'user_name' => $userName,
            'comment_text' => $request->comment_text,
            'is_admin' => false,
        ]);

        // Smart Context-Aware Logic for Admin Reply
        $lower = strtolower($request->comment_text);
        $reply = "";
        
        // Randomized Greeting/Prefix
        $prefixes = [
            "Halo Kak!", "Siap Kak!", "Wah, pertanyaan bagus nih!", 
            "Senang sekali Kakak tanya ini.", "Berikut infonya ya Kak:",
            "Terima kasih atas pertanyaannya!", "Mari saya bantu jelaskan ya."
        ];
        $prefix = $prefixes[array_rand($prefixes)];

        if (str_contains($lower, 'daftar') || str_contains($lower, 'registrasi') || str_contains($lower, 'gabung') || str_contains($lower, 'masuk') || str_contains($lower, 'bagaimana') || str_contains($lower, 'gimana') || str_contains($lower, 'cara')) {
            $reply = "$prefix Untuk mendaftar, Kakak cukup klik saja tombol 'DAFTAR SEKARANG' di pojok kanan bawah dashboard ini. Semuanya bisa dilakukan online tanpa ribet, lho! 👍 Apakah sudah dicoba klik tombolnya?";
        } else if (str_contains($lower, 'biaya') || str_contains($lower, 'harga') || str_contains($lower, 'bayar') || str_contains($lower, 'tarif') || str_contains($lower, 'diskon') || str_contains($lower, 'promo') || str_contains($lower, 'mahal') || str_contains($lower, 'murah')) {
            $reply = "$prefix Detail biaya sangat bervariasi tergantung program pilihan Kakak, mulai dari Rp 150.000 saja. Kakak bisa lihat rincian lengkapnya di formulir pendaftaran setelah klik tombol 'DAFTAR SEKARANG' ya!";
        } else if (str_contains($lower, 'lokasi') || str_contains($lower, 'alamat') || str_contains($lower, 'pare') || str_contains($lower, 'kediri') || str_contains($lower, 'dimana') || str_contains($lower, 'tempat')) {
            $reply = "$prefix Kampus BEC berada di jantung Kampung Inggris Pare, Kediri, Jawa Timur. Alamat lengkapnya di Jl. Anggrek No. 1. Lokasinya sangat strategis dan dekat dengan fasilitas umum. Kakak mau datang dari kota mana?";
        } else if (str_contains($lower, 'kelas') || str_contains($lower, 'offline') || str_contains($lower, 'online') || str_contains($lower, 'asrama') || str_contains($lower, 'camp') || str_contains($lower, 'mulai')) {
            $reply = "$prefix Kami punya kelas offline (langsung di asrama) dan kelas online interaktif. Pendaftaran kelas baru ada di tanggal 10 dan 25 setiap bulannya. Mau belajar langsung di tempat atau dari rumah nih?";
        } else if (str_contains($lower, 'fasilitas') || str_contains($lower, 'ruang') || str_contains($lower, 'kamar') || str_contains($lower, 'foto') || str_contains($lower, 'lihat')) {
            $reply = "$prefix Di BEC, fasilitas lengkap mulai dari asrama bersih sampai area belajar gazebo. Kakak bisa klik menu 'Daftar Ruangan' di kiri layar untuk lihat detail foto 360 tiap ruangannya. Keren banget kan?";
        } else if (str_contains($lower, 'sertifikat') || str_contains($lower, 'ijazah') || str_contains($lower, 'hasil') || str_contains($lower, 'belajar')) {
            $reply = "$prefix Tenang Kak, setiap program sudah termasuk Sertifikat Resmi yang bisa menambah nilai portofolio Kakak. Kalau rajin, nanti skornya bakal mantap juga!";
        } else if (str_contains($lower, 'halo') || str_contains($lower, 'hi') || str_contains($lower, 'p') || str_contains($lower, 'salam') || str_contains($lower, 'pagi') || str_contains($lower, 'siang') || str_contains($lower, 'malam')) {
            $reply = "Halo juga Kak! Ada yang bisa saya bantu terkait pendaftaran atau penggunaan Virtual Tour ini?";
        } else if (str_contains($lower, 'makasih') || str_contains($lower, 'terima kasih') || str_contains($lower, 'tq') || str_contains($lower, 'thanks')) {
            $reply = "Sama-sama Kak! Senang bisa membantu. Kabari ya kalau sudah daftar, tim kami siap menyambut Kakak di BEC! 🔥";
        } else {
            $reply = "Halo Sobat! Pertanyaan yang bagus. Saya sarankan Sobat cek menu pendaftaran atau hubungi CS kami di WhatsApp via link pendaftaran untuk respon yang lebih detail. Jadi kapan rencananya Sobat mau gabung?";
        }

        $adminComment = TutorialComment::create([
            'user_name' => 'Admin Bot',
            'comment_text' => $reply,
            'is_admin' => true,
        ]);

        return response()->json([
            'success' => true, 
            'user_comment' => $userComment,
            'admin_comment' => $adminComment
        ]);
    }
}
