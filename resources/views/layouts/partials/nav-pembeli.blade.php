<nav class="bg-[#FAE3AC] text-gray-800 shadow-md border-b border-gray-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-0 flex justify-between items-center py-4">
        <!-- Logo -->
        <div class="flex items-center gap-3">
            <img src="{{ asset('image/logo-supplify.png') }}" alt="Supplify Logo" class="h-[55px] w-auto">
        </div>

        <!-- Hamburger Toggle (mobile) -->
        <button id="menu-toggle" class="md:hidden text-2xl focus:outline-none">
            <i class="fa-solid fa-bars" id="menu-icon"></i>
        </button>

        <!-- Menu Navigasi -->
        <div id="menu" 
             class="hidden md:flex flex-col md:flex-row gap-6 md:items-center font-semibold 
                    absolute md:static top-[70px] left-0 w-full md:w-auto bg-[#FAE3AC] md:bg-transparent 
                    px-6 md:px-0 py-4 md:py-0 shadow-md md:shadow-none z-50
                    transition-all duration-300 ease-in-out">

            <a href="{{ route('pembeli.dashboard') }}" class="hover:text-blue-700">Dashboard</a>
            <a href="{{ route('pembeli.profile.index') }}" class="hover:text-blue-700">Biodata</a>
            <a href="{{ route('pembeli.marketplace.index') }}" class="hover:text-blue-700">Marketplace</a>

            <a href="{{ route('pembeli.cart.index') }}" class="hover:text-blue-700 relative">
                Keranjang
                @if($totalCart > 0)
                <span class="absolute -top-2 -right-3 bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full">
                    {{ $totalCart }}
                </span>
                @endif
            </a>

            <a href="{{ route('pembeli.transaksi.index') }}" class="hover:text-blue-700">Riwayat Pembelian</a>

            <!-- Logout Button -->
            <form method="POST" action="{{ route('logout') }}" id="logout-form" class="mt-3 md:mt-0">
                @csrf
                <button type="button" id="logout-btn" 
                        class="bg-white text-yellow-600 px-4 py-2 rounded-lg font-semibold shadow hover:bg-gray-100 transition">
                    Logout
                </button>
            </form>
        </div>
    </div>
</nav>

{{-- SweetAlert2 --}}
<script src="{{ asset('js/sweetalert2.all.min.js') }}"></script>
<script>
    const menuToggle = document.getElementById('menu-toggle');
    const menuIcon = document.getElementById('menu-icon');
    const menu = document.getElementById('menu');

    // Toggle menu mobile
    menuToggle.addEventListener('click', () => {
        menu.classList.toggle('hidden');
        menu.classList.toggle('flex');

        if (menu.classList.contains('hidden')) {
            menuIcon.classList.remove('fa-xmark');
            menuIcon.classList.add('fa-bars');
        } else {
            menuIcon.classList.remove('fa-bars');
            menuIcon.classList.add('fa-xmark');
        }
    });

    // Logout confirm
    document.getElementById('logout-btn').addEventListener('click', function (e) {
        e.preventDefault();

        Swal.fire({
            title: 'Yakin mau logout?',
            text: "Kamu akan keluar dari akun ini.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Logout',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('logout-form').submit();
            }
        });
    });
</script>
