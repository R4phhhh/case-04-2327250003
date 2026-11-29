
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyWebsite - Login & Register</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .auth-bg {
            background: linear-gradient(135deg, #1e3a8a, #3b82f6);
        }
    </style>
</head>

<body class="min-h-screen auth-bg flex items-center justify-center p-5">

    <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl p-8">

        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-blue-700">
                MyWebsite
            </h1>

            <p class="text-gray-500 mt-2">
                Selamat datang! Silakan masuk atau daftar akun.
            </p>
        </div>

        <!-- Pilihan Login dan Register -->
        <div class="flex bg-gray-100 rounded-lg p-1 mb-6">

            <button type="button"
                id="loginTab"
                onclick="showLogin()"
                class="w-1/2 py-2 rounded-lg bg-blue-600 text-white font-semibold">
                Login
            </button>

            <button type="button"
                id="registerTab"
                onclick="showRegister()"
                class="w-1/2 py-2 rounded-lg text-gray-600 font-semibold">
                Register
            </button>

        </div>

        <!-- FORM LOGIN -->
        <div id="loginForm">

            <h2 class="text-xl font-bold text-gray-800 mb-5">
                Login ke Akun
            </h2>

            <form action="{{ route('login') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">
                        Email
                    </label>

                    <input type="email" name="email"
                        value="{{ old('email') }}"
                        placeholder="Masukkan email"
                        required
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="mb-5">
                    <label class="block text-gray-700 mb-2">
                        Password
                    </label>

                    <input type="password" name="password"
                        placeholder="Masukkan password"
                        required
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition">
                    Login
                </button>
            </form>

            <p class="text-center text-gray-500 mt-6 text-sm">
                Belum memiliki akun?
                <button type="button" onclick="showRegister()"
                    class="text-blue-600 font-semibold">
                    Register
                </button>
            </p>

        </div>


        <!-- FORM REGISTER -->
        <div id="registerForm" class="hidden">

            <h2 class="text-xl font-bold text-gray-800 mb-5">
                Buat Akun Baru
            </h2>

            <form action="{{ route('register') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">
                        Nama Lengkap
                    </label>

                    <input type="text" name="name"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama lengkap"
                        required
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">
                        Email
                    </label>

                    <input type="email" name="email"
                        value="{{ old('email') }}"
                        placeholder="Masukkan email"
                        required
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">
                        Password
                    </label>

                    <input type="password" name="password"
                        placeholder="Buat password"
                        required
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="mb-5">
                    <label class="block text-gray-700 mb-2">
                        Konfirmasi Password
                    </label>

                    <input type="password" name="password_confirmation"
                        placeholder="Ulangi password"
                        required
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition">
                    Register
                </button>
            </form>

            <p class="text-center text-gray-500 mt-6 text-sm">
                Sudah memiliki akun?
                <button type="button" onclick="showLogin()"
                    class="text-blue-600 font-semibold">
                    Login
                </button>
            </p>

        </div>

        <!-- Footer -->
        <p class="text-center text-gray-400 text-xs mt-8">
            &copy; 2026 MyWebsite. All Rights Reserved.
        </p>

    </div>


    <!-- JavaScript -->
    <script>
        function showLogin() {
            document.getElementById('loginForm').classList.remove('hidden');
            document.getElementById('registerForm').classList.add('hidden');

            document.getElementById('loginTab').className =
                'w-1/2 py-2 rounded-lg bg-blue-600 text-white font-semibold';

            document.getElementById('registerTab').className =
                'w-1/2 py-2 rounded-lg text-gray-600 font-semibold';
        }

        function showRegister() {
            document.getElementById('registerForm').classList.remove('hidden');
            document.getElementById('loginForm').classList.add('hidden');

            document.getElementById('registerTab').className =
                'w-1/2 py-2 rounded-lg bg-blue-600 text-white font-semibold';

            document.getElementById('loginTab').className =
                'w-1/2 py-2 rounded-lg text-gray-600 font-semibold';
        }
    </script>

</body>
</html>