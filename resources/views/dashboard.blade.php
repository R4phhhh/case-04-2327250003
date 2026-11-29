
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard Pengguna
        </h2>
    </x-slot>

    <div class="py-10 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- SAMBUTAN --}}
            <div class="mb-8">
                <h1 class="text-2xl font-bold text-gray-800">
                    Selamat datang, {{ $user->name }}!
                </h1>
                <p class="text-gray-500 mt-1">
                    Selamat datang di layanan pemesanan kamar hotel kami.
                </p>
            </div>

            {{-- RINGKASAN --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">

                <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                    <p class="text-gray-500 text-sm">Total Pemesanan</p>
                    <h2 class="text-3xl font-bold text-gray-800 mt-2">
                        {{ $totalBookings }}
                    </h2>
                    <p class="text-sm text-gray-400 mt-2">
                        Seluruh pemesanan kamar Anda
                    </p>
                </div>

                <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                    <p class="text-gray-500 text-sm">Menunggu Persetujuan</p>
                    <h2 class="text-3xl font-bold text-yellow-600 mt-2">
                        {{ $pendingBookings }}
                    </h2>
                    <p class="text-sm text-gray-400 mt-2">
                        Pemesanan yang sedang menunggu Admin
                    </p>
                </div>

            </div>

            {{-- MENU CEPAT --}}
            <div class="bg-white rounded-xl shadow-sm p-6 mb-8 border border-gray-100">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                    Menu Utama
                </h3>

                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('room.index') }}"
                       class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg text-sm font-medium">
                        Lihat Kamar
                    </a>

                    <a href="{{ route('bookings.index') }}"
                       class="bg-gray-800 hover:bg-gray-900 text-white px-5 py-3 rounded-lg text-sm font-medium">
                        Pemesanan Saya
                    </a>

                    <a href="{{ route('announcements.index') }}"
                       class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-5 py-3 rounded-lg text-sm font-medium">
                        Pengumuman
                    </a>
                </div>
            </div>

            {{-- PEMESANAN TERBARU --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-100 flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-gray-800">
                        Pemesanan Terbaru
                    </h3>

                    <a href="{{ route('bookings.index') }}"
                       class="text-blue-600 hover:text-blue-800 text-sm">
                        Lihat Semua
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-50 text-gray-500">
                            <tr>
                                <th class="px-6 py-4">Kode Pemesanan</th>
                                <th class="px-6 py-4">Tipe Kamar</th>
                                <th class="px-6 py-4">Check-in</th>
                                <th class="px-6 py-4">Check-out</th>
                                <th class="px-6 py-4">Total Harga</th>
                                <th class="px-6 py-4">Status</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @forelse ($latestBookings as $booking)
                                <tr>
                                    <td class="px-6 py-4 font-medium text-gray-800">
                                        {{ $booking->booking_code }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-600">
                                        {{ $booking->bookingDetails->first()?->room?->roomType?->name ?? '-' }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-600">
                                        {{ $booking->check_in->format('d/m/Y') }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-600">
                                        {{ $booking->check_out->format('d/m/Y') }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-600">
                                        Rp{{ number_format($booking->total_price, 0, ',', '.') }}
                                    </td>

                                    <td class="px-6 py-4">
                                        @if ($booking->status === 'pending')
                                            <span class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-700">
                                                Menunggu
                                            </span>
                                        @elseif ($booking->status === 'accepted')
                                            <span class="px-3 py-1 rounded-full bg-green-100 text-green-700">
                                                Diterima
                                            </span>
                                        @elseif ($booking->status === 'rejected')
                                            <span class="px-3 py-1 rounded-full bg-red-100 text-red-700">
                                                Ditolak
                                            </span>
                                        @elseif ($booking->status === 'cancelled')
                                            <span class="px-3 py-1 rounded-full bg-gray-100 text-gray-600">
                                                Dibatalkan
                                            </span>
                                        @else
                                            <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700">
                                                {{ ucfirst($booking->status) }}
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-10 text-center text-gray-500">
                                        Belum ada pemesanan kamar.
                                        <div class="mt-3">
                                            <a href="{{ route('room.index') }}"
                                               class="text-blue-600 hover:underline">
                                                Mulai pesan kamar
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>