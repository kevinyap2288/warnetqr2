<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pembayaran</title>
    <style>
        body {
            background: linear-gradient(135deg, #0d0d16, #1a1a2e);
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 2rem;
            color: #fff;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #e0e0ff;
        }

        .table-container {
            background: #111122;
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0px 6px 40px rgba(0,0,0,0.6);
            max-width: 900px;
            margin: 0 auto;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            color: #fff;
        }

        th, td {
            padding: 12px;
            text-align: center;
        }

        th {
            background: #1f1f33;
            color: #cfccec;
            font-weight: bold;
            border-bottom: 2px solid #333;
        }

        tr:nth-child(even) {
            background: #191933;
        }

        tr:hover {
            background: #222244;
        }

        .status-valid {
            color: #00ffd1;
            font-weight: bold;
            text-shadow: 0 0 6px rgba(0,255,209,0.2);
        }

        .status-pending {
            color: #ffcc00;
            font-weight: bold;
        }

        .btn {
            padding: 6px 12px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            font-size: 13px;
            font-weight: bold;
        }

        .btn-danger {
            background: #e74c3c;
            color: #fff;
        }

        .btn-danger:hover {
            opacity: 0.85;
        }
    </style>
</head>
<body>
    <h2>Daftar Pembayaran</h2>

    <div class="table-container">
        @if(session('success'))
            <div style="background:#0b2a3a;padding:10px;border-radius:6px;color:#b7f8ff;margin-bottom:12px;text-align:center;">
                {{ session('success') }}
            </div>
        @endif

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nomor PC</th>
                    <th>Durasi</th>
                    <th>Harga</th>
                    <th>Metode</th>
                    <th>Status</th>
                    <th>Waktu Bayar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $payment)
                    <tr>
                        <td>{{ $payment->id_pembayaran }}</td>
                        <td>{{ $payment->session->computer->nomor_pc ?? '-' }}</td>
                        <td>{{ $payment->session->durasi ?? '-' }} Jam</td>
                        <td>Rp {{ number_format($payment->harga,0,',','.') }}</td>
                        <td>{{ ucfirst($payment->metode_pembayaran) }}</td>
                        <td class="status-{{ $payment->status }}">
                            {{ ucfirst($payment->status) }}
                        </td>
                        <td>{{ $payment->waktu_bayar }}</td>
                        <td>
                            <form action="{{ route('payments.destroy',$payment->id_pembayaran) }}" method="POST" onsubmit="return confirm('Yakin hapus pembayaran ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8">Belum ada data pembayaran</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>
