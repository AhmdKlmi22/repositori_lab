<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Repositori Lab</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .lab-bg {
            position: relative;
            min-height: 100vh;
            min-height: 100dvh;
            isolation: isolate;
            overflow-x: hidden;
        }

        /* Lapisan foto yang di-blur */
        .lab-bg::before {
            content: "";
            position: fixed;
            inset: -20px;                 /* dilebihkan agar tepi blur tidak terlihat putih */
            background-image: url("{{ asset('images/lab.jpg') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            filter: blur(4px);            /* ubah 3px = lebih halus, 6px = lebih kuat */
            z-index: -2;
        }

        /* Overlay tipis agar kartu login makin kontras */
        .lab-bg::after {
            content: "";
            position: fixed;
            inset: 0;
            background: linear-gradient(rgba(15, 23, 42, 0.3), rgba(15, 23, 42, 0.45));
            z-index: -1;
        }
    </style>
</head>
<body class="lab-bg flex items-center justify-center px-4 py-8">

    <div class="w-full max-w-md bg-white/90 backdrop-blur-sm rounded-xl shadow-2xl p-6 sm:p-8">
        <div class="text-center mb-6">
            <h2 class="text-2xl font-bold text-slate-800">Repositori Lab</h2>
            <p class="text-sm text-slate-500 mt-1">Masuk menggunakan Nomor Induk Anda</p>
        </div>

        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-100 border border-red-300 text-red-700 text-sm rounded-lg">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nomor Induk (NIM / NIDN)</label>
                <input type="text" name="nomor_induk" value="{{ old('nomor_induk') }}" required autofocus
                    class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                <input type="password" name="password" required
                    class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2.5 rounded-lg transition duration-200">
                Masuk
            </button>
        </form>
    </div>

</body>
</html>