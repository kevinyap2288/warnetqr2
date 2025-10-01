<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Pembayaran - PC {{ $computer->nomor_pc }}</title>
<style>
    body {
        background: linear-gradient(135deg, #0d0d16, #1a1a2e);
        font-family: Arial, sans-serif;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        margin: 0;
    }
    .card {
        background: #111122;
        padding: 2rem;
        border-radius: 12px;
        box-shadow: 0px 6px 40px rgba(0,0,0,0.6);
        width: 420px;
        color: white;
        text-align: left;
    }
    .card h2 { color: #e0e0ff; margin: 0 0 10px; text-align:center; }
    .row { margin-bottom:12px; }
    label { display:block; font-size:13px; color:#cfccec; margin-bottom:6px; }
    .muted { color:#9aa7b2; font-size:13px; margin-bottom:6px; }
    select, input[type="number"] {
        width:100%;
        padding:10px;
        border-radius:6px;
        border:none;
        background:#1f1f33;
        color:#fff;
        font-size:14px;
    }
    .total {
        margin-top:12px;
        font-size:18px;
        text-align:center;
        color:#00ffd1;
        text-shadow:0 0 8px rgba(0,255,209,0.15);
    }
    .pay-btn {
        margin-top:16px;
        width:100%;
        padding:12px;
        background: linear-gradient(90deg,#00bfff,#00ffcc);
        border:none;
        color:#111;
        font-weight:bold;
        border-radius:8px;
        cursor:pointer;
        font-size:16px;
    }
    .pay-btn:hover { opacity:0.95; }
    .gopay-logo { display:block; margin:14px auto; width:120px; }
    .alert { background:#0b2a3a; padding:8px 12px; border-radius:6px; color:#b7f8ff; margin-bottom:12px; text-align:center;}
</style>
</head>
<body>
    <div class="card">
        <h2>Pembayaran — GoPay</h2>

        @if(session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        <div class="row">
            <label>Nomor PC</label>
            <div class="muted">#{{ $computer->nomor_pc }}</div>
        </div>

        <div class="row">
            <label>Harga per Jam</label>
            <div class="muted">Rp 20.000 / jam</div>
        </div>

        <img src="https://upload.wikimedia.org/wikipedia/commons/2/2e/Gopay_logo.svg" alt="GoPay" class="gopay-logo">

        <form action="{{ route('payments.store') }}" method="POST" id="payForm">
            @csrf
            <input type="hidden" name="computer_id" value="{{ $computer->id_komputer }}">

            <div class="row">
                <label for="duration">Pilih Durasi (jam)</label>
                <select name="duration" id="duration" required>
                    @for ($i = 1; $i <= 12; $i++)
                        <option value="{{ $i }}">{{ $i }} Jam</option>
                    @endfor
                </select>
            </div>

            <div class="total">
                Total: <span id="totalPrice">Rp 20.000</span>
            </div>

            <button type="submit" class="pay-btn">Bayar dengan GoPay</button>
        </form>
    </div>

<script>
    (function(){
        const durationEl = document.getElementById('duration');
        const totalEl = document.getElementById('totalPrice');
        const rate = 20000;

        function formatRupiah(n) {
            return 'Rp ' + n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }

        function update() {
            const hours = parseInt(durationEl.value, 10) || 1;
            const total = hours * rate;
            totalEl.textContent = formatRupiah(total);
        }

        durationEl.addEventListener('change', update);
        window.addEventListener('DOMContentLoaded', update);
    })();
</script>
</body>
</html>
