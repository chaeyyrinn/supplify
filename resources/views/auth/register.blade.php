<x-guest-layout>
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <body class="bg-[#1F2544] dark:bg-gray-900 min-h-screen flex items-center justify-center px-4 py-8">
        <div class="flex flex-col md:flex-row bg-[#1F2544] dark:bg-gray-800 rounded-2xl shadow-2xl overflow-hidden w-full max-w-5xl min-h-[600px]">

            <!-- Bagian Gambar -->
            <div class="md:w-1/2 hidden md:block relative">
                <img src="{{ asset('image/login-image.jpg') }}" alt="Register Image"
                    class="object-cover h-full w-full" />
                <div class="absolute top-3 left-3">
                    <img src="{{ asset('image/logo-putih.png') }}" alt="Logo" class="w-20 md:w-24">
                </div>
            </div>

            <!-- Bagian Form -->
            <div class="md:w-1/2 w-full p-6 sm:p-10 md:p-12 text-white flex flex-col justify-center">
                <h2 class="text-2xl md:text-3xl font-bold text-center mb-8 text-white dark:text-gray-100">Register Akun</h2>

                <form method="POST" action="{{ route('register') }}" class="flex flex-col items-center space-y-4">
                    @csrf

                    <!-- Name -->
                    <div class="w-full sm:w-[400px]">
                        <x-text-input id="name"
                            class="w-full h-[50px] sm:h-[55px] px-4 py-3 rounded-lg bg-[#2F365E] dark:bg-gray-700 
                            text-white placeholder-gray-300 dark:placeholder-gray-400 border-0 focus:outline-none focus:ring-2 focus:ring-yellow-400"
                            type="text" name="name" :value="old('name')" required autofocus placeholder="Nama" />
                        <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-400" />
                    </div>

                    <!-- Email -->
                    <div class="w-full sm:w-[400px]">
                        <x-text-input id="email" type="email"
                            class="w-full h-[50px] sm:h-[55px] px-4 py-3 rounded-lg bg-[#2F365E] dark:bg-gray-700 
                            text-white placeholder-gray-300 dark:placeholder-gray-400 border-0 focus:outline-none focus:ring-2 focus:ring-yellow-400"
                            name="email" :value="old('email')" required placeholder="Email" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-400" />
                    </div>

                    <!-- Password -->
                    <div class="relative w-full sm:w-[400px]">
                        <x-text-input id="password"
                            class="w-full h-[50px] sm:h-[55px] px-4 py-3 pr-12 rounded-lg bg-[#2F365E] dark:bg-gray-700 
                            text-white placeholder-gray-300 dark:placeholder-gray-400 border-0 focus:outline-none focus:ring-2 focus:ring-yellow-400"
                            type="password" name="password" required placeholder="Password" />
                        <button type="button" onclick="togglePassword('password', this)"
                            class="absolute inset-y-0 right-4 flex items-center text-gray-400 hover:text-yellow-400">
                            <i class="fa-solid fa-eye-slash"></i>
                        </button>
                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-400" />
                    </div>

                    <!-- Confirm Password -->
                    <div class="relative w-full sm:w-[400px]">
                        <x-text-input id="password_confirmation"
                            class="w-full h-[50px] sm:h-[55px] px-4 py-3 pr-12 rounded-lg bg-[#2F365E] dark:bg-gray-700 
                            text-white placeholder-gray-300 dark:placeholder-gray-400 border-0 focus:outline-none focus:ring-2 focus:ring-yellow-400"
                            type="password" name="password_confirmation" required placeholder="Konfirmasi Password" />
                        <button type="button" onclick="togglePassword('password_confirmation', this)"
                            class="absolute inset-y-0 right-4 flex items-center text-gray-400 hover:text-yellow-400">
                            <i class="fa-solid fa-eye-slash"></i>
                        </button>
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-400" />
                    </div>

                    <!-- Role -->
                    <div class="w-full sm:w-[400px]">
                        <select id="role" name="role" required
                            class="w-full h-[50px] sm:h-[55px] px-4 py-3 rounded-lg bg-[#2F365E] dark:bg-gray-700 
                            text-white placeholder-gray-300 dark:placeholder-gray-400 border-0 focus:outline-none focus:ring-2 focus:ring-yellow-400">
                            <option value="">Pilih Role</option>
                            <option value="pembeli" {{ old('role') == 'pembeli' ? 'selected' : '' }}>Pembeli</option>
                            <option value="penjual" {{ old('role') == 'penjual' ? 'selected' : '' }}>Penjual</option>
                        </select>
                        <x-input-error :messages="$errors->get('role')" class="mt-2 text-red-400" />
                    </div>

                    <!-- Submit -->
                    <div class="w-full sm:w-[400px]">
                        <button type="submit"
                            class="w-full h-[50px] sm:h-[55px] py-3 rounded-lg bg-[#FAE3AC] text-[#1F2544] font-semibold hover:bg-[#e2cd90] transition">
                            Register
                        </button>
                    </div>

                    <!-- Link Login -->
                    <p class="text-sm text-gray-300 dark:text-gray-400 text-center">
                        Sudah punya akun?
                        <a href="{{ route('login') }}" class="text-[#F5DEB3] hover:underline">Login disini</a>
                    </p>
                </form>
            </div>
        </div>
    </body>
</x-guest-layout>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: "{{ session('success') }}",
        timer: 1500,
        confirmButtonColor: '#1f2544'
    }).then(() => {
        window.location.href = "{{ route('login') }}";
    });
</script>
@endif

@if ($errors->any())
<script>
    Swal.fire({
        icon: 'error',
        title: 'Oops...',
        html: `
            <ul style="text-align: left; margin:0; padding-left:18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        `,
        confirmButtonColor: '#d33',
        confirmButtonText: 'Coba Lagi'
    });
</script>
@endif

<script>
    function togglePassword(inputId, button) {
        const input = document.getElementById(inputId);
        const icon = button.querySelector("i");
        if (input.type === "password") {
            input.type = "text";
            icon.classList.replace("fa-eye-slash", "fa-eye");
        } else {
            input.type = "password";
            icon.classList.replace("fa-eye", "fa-eye-slash");
        }
    }
</script>
