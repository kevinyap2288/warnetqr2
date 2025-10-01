<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Komputer</title>
    <style>
        body {
            background: linear-gradient(135deg, #0d0d16, #1a1a2e);
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .card {
            background: #111122;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0px 4px 25px rgba(0,0,0,0.6);
            width: 400px;
            color: white;
            text-align: center;
        }

        .card h2 {
            margin-bottom: 20px;
            color: #e0e0ff;
        }

        .card p {
            font-size: 16px;
            margin: 10px 0;
        }

        .card button {
            margin-top: 20px;
            width: 100%;
            padding: 12px;
            background: linear-gradient(90deg, #6a0dad, #9d4edd);
            border: none;
            color: white;
            font-weight: bold;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.3s;
        }

        .card button:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>
    <div class="card">
        <h2>Pilih Komputer</h2>
        <p><strong>Nomor PC:</strong> {{ $computer->nomor_pc }}</p>
        <p><strong>Status:</strong> {{ $computer->status }}</p>

        <a href="{{ route('payments.show', $computer->id_komputer) }}">
    <button type="button">Lanjut ke Pembayaran</button>
</a>


    </div>
</body>
</html>
