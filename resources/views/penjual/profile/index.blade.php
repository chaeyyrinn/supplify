<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl sm:text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            Biodata Perusahaan
        </h2>
    </x-slot>

    <div class="py-6 sm:py-10">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-md rounded-2xl overflow-hidden border border-gray-200 dark:border-gray-700">
                <div class="p-6 sm:p-8 text-gray-900 dark:text-gray-100">

                    {{-- Alert --}}
                    @if(session('success'))
                        <div class="mb-4 flex items-center gap-2 p-3 sm:p-4 text-green-800 bg-green-100 border border-green-300 rounded-lg text-sm font-medium">
                            ✅ {{ session('success') }}
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="mb-4 flex items-center gap-2 p-3 sm:p-4 text-red-800 bg-red-100 border border-red-300 rounded-lg text-sm font-medium">
                            ⚠ {{ session('error') }}
                        </div>
                    @endif

                    {{-- Header Profile --}}
                    <div class="flex items-center gap-4 pb-4 sm:pb-6 border-b border-gray-200 dark:border-gray-700">
                        <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-full flex items-center justify-center bg-blue-600 text-white text-lg sm:text-xl font-bold">
                            {{ strtoupper(substr($penjual->name, 0, 1)) }}
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-base sm:text-lg font-semibold truncate">{{ $penjual->name }}</h3>
                            <p class="text-gray-500 dark:text-gray-400 text-xs sm:text-sm truncate">{{ $penjual->email }}</p>
                        </div>
                    </div>

                    {{-- Detail Info --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-y-3 sm:gap-y-4 gap-x-6 sm:gap-x-8 mt-4 sm:mt-6 text-sm">
                        <div>
                            <p class="font-semibold">Alamat</p>
                            <p class="break-words">{{ $penjual->profile->alamat ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="font-semibold">No HP</p>
                            <p>{{ $penjual->profile->no_hp ?? '-' }}</p>
                        </div>
                        <div class="md:col-span-2">
                            <p class="font-semibold">Nama Perusahaan</p>
                            <p class="break-words">{{ $penjual->profile->nama_perusahaan ?? '-' }}</p>
                        </div>
                    </div>

                    {{-- Action --}}
                    <div class="mt-6 sm:mt-8 flex justify-end">
                        <a href="{{ route('penjual.profile.edit') }}"
                           class="inline-flex items-center gap-2 px-4 sm:px-6 py-2.5 sm:py-3 bg-blue-600 text-white text-sm sm:text-base font-medium rounded-xl shadow-md hover:bg-blue-700 transition-all duration-300">
                            Edit Biodata
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
