<?php

namespace App\Http\Controllers;

use App\Models\Computer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class ComputerController extends Controller
{
    public function index()
    {
        $computers = Computer::all();
        return view('computers.index', compact('computers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nomor_pc' => 'required|unique:computers',
            'status'   => 'required'
        ]);

        $computer = Computer::create($request->all());

        // Buat link ke halaman pemilihan pc (pakai model binding)
        $url = route('computers.select', $computer);

        $fileName = 'qr_'.$computer->id.'.png';
        $path = 'qrcodes/'.$fileName;

       $qrImage = QrCode::format('svg')
    ->size(200)
    ->generate($url);

Storage::disk('public')->put('qrcodes/qr_'.$computer->id.'.svg', $qrImage);

$computer->qr_code = 'qr_'.$computer->id.'.svg';
$computer->save();

        return redirect()->route('computers.index')->with('success','Komputer berhasil ditambahkan');
    }

    public function update(Request $request, Computer $computer)
    {
        $request->validate([
    'nomor_pc' => 'required|unique:computers,nomor_pc,' . $computer->id_komputer . ',id_komputer',
    'status'   => 'required',
]);


        $computer->update($request->all());

        return redirect()->route('computers.index')->with('success','Komputer berhasil diupdate');
    }

    public function destroy(Computer $computer)
    {
        $computer->delete();
        return redirect()->route('computers.index')->with('success','Komputer berhasil dihapus');
    }

    public function select(Computer $computer)
    {
        return view('computers.select', compact('computer'));
    }
}
