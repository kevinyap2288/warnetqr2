<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Computer;
use App\Models\ActivationSession; // pastikan model ini ada
use Illuminate\Http\Request;
use Carbon\Carbon;

class PaymentController extends Controller
{
    // optional: list semua pembayaran (admin)
    public function index()
    {
        $payments = Payment::with('computer', 'activationSession')->latest()->get();
        return view('payments.index', compact('payments'));
    }

    // tampilkan halaman pembayaran untuk 1 komputer (form berada di halaman ini)
    public function show(Computer $computer)
    {
        return view('payments.show', compact('computer'));
    }

    // proses simpan pembayaran + buat activation session
    public function store(Request $request)
{
    $request->validate([
        'computer_id' => 'required|exists:computers,id_komputer',
        'duration'    => 'required|integer|min:1|max:24',
    ]);

    $computer = Computer::where('id_komputer', $request->computer_id)->firstOrFail();
    $duration = (int) $request->duration;
    $ratePerHour = 20000;
    $price = $duration * $ratePerHour;

    $now = Carbon::now();
    $waktu_mulai = $now;
    $waktu_selesai = $now->copy()->addHours($duration);

    $activation = ActivationSession::create([
        'id_komputer'   => $computer->id_komputer,
        'waktu_mulai'   => $waktu_mulai,
        'waktu_selesai' => $waktu_selesai,
        'durasi'        => $duration,
        'status'        => 'aktif',
    ]);

    $payment = Payment::create([
        'id_komputer'       => $computer->id_komputer,
        'id_aktivitas'      => $activation->id_aktivasi,
        'metode_pembayaran' => 'gopay',
        'harga'             => $price,
        'waktu_bayar'       => $now,
        'status'            => 'valid',
    ]);

    return redirect()->route('payments.show', $computer->id_komputer)
        ->with('success', 'Pembayaran berhasil dibuat. Total: Rp ' . number_format($price,0,',','.'));
}

}
