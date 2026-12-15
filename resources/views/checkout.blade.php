<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout Pembayaran DOKU</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white p-6 rounded-lg shadow-md w-96">
        <h2 class="text-xl font-bold mb-4 text-gray-800">Pembayaran DOKU</h2>

        <!-- TAMPILKAN NOTIFIKASI ERROR JIKA REQUEST GAGAL -->
        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-100 border border-red-400 text-red-700 text-sm rounded break-words">
                <strong>Error:</strong>
                <ul class="mt-1 list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('doku.process') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="block text-sm font-semibold mb-1">Jumlah (IDR)</label>
                <input type="number" name="amount" value="50000" class="w-full border p-2 rounded" required>
            </div>
            <div class="mb-3">
                <label class="block text-sm font-semibold mb-1">Nama</label>
                <input type="text" name="customer_name" class="w-full border p-2 rounded" required>
            </div>
            <div class="mb-3">
                <label class="block text-sm font-semibold mb-1">Email</label>
                <input type="email" name="customer_email" class="w-full border p-2 rounded" required>
            </div>
            <button type="submit" class="w-full bg-red-600 text-white font-bold py-2 rounded hover:bg-red-700">
                Bayar Sekarang
            </button>
        </form>
    </div>
</body>
</html>