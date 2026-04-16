@extends('layouts.user')

{{-- Halaman utama user untuk melihat flight, membuat booking, dan mengecek riwayat pesanan. --}}
@section('content')
    <div
        {{-- Data dari Laravel dikirim ke Alpine supaya popup booking bisa berjalan tanpa pindah halaman. --}}
        x-data="bookingDashboard({
            flights: {{ \Illuminate\Support\Js::from(
                $flights->map(fn ($flight) => [
                    'id' => $flight->id,
                    'airline' => $flight->airline->name,
                    'flight_number' => $flight->flight_number,
                    'origin' => $flight->origin,
                    'destination' => $flight->destination,
                    'departure_date' => $flight->departure_date->format('d M Y'),
                    'departure_time' => substr($flight->departure_time, 0, 5) . ' WIB',
                    'arrival_date' => $flight->arrival_date->format('d M Y'),
                    'arrival_time' => substr($flight->arrival_time, 0, 5) . ' WIB',
                    'available_seats' => $flight->available_seats,
                    'seats_remaining' => $flight->seatsRemaining(),
                    'price' => (float) $flight->price,
                    'status' => $flight->status,
                ])->values()
            ) }},
            user: {{ \Illuminate\Support\Js::from(['name' => auth()->user()->name, 'email' => auth()->user()->email]) }},
            old: {{ \Illuminate\Support\Js::from([
                'flight_id' => old('flight_id'),
                'passenger_name' => old('passenger_name'),
                'email' => old('email'),
                'phone' => old('phone'),
                'class' => old('class'),
                'payment_method' => old('payment_method'),
                'payment_channel' => old('payment_channel'),
                'seat_number' => old('seat_number'),
            ]) }},
            paymentOptions: {{ \Illuminate\Support\Js::from($paymentOptions) }},
            hasErrors: {{ $errors->any() ? 'true' : 'false' }},
        })"
        x-init="init()"
        class="space-y-8"
    >
        {{-- Ringkasan singkat untuk user: booking terdekat dan jumlah data utama. --}}
        <section id="overview">
            <div class="card-shell overflow-hidden">
                <div class="grid gap-8 p-8 lg:grid-cols-[1.1fr_0.9fr]">
                    <div>
                        <div class="inline-flex rounded-full border border-blue-100 bg-blue-50 px-4 py-2 text-xs font-semibold uppercase tracking-[0.18em] text-blue-700">
                            Dashboard Pengguna
                        </div>
                        <h1 class="mt-5 text-3xl font-semibold tracking-tight text-slate-900 sm:text-4xl">
                            Pesan penerbangan favorit Anda dengan alur yang cepat dan rapi.
                        </h1>
                        <p class="mt-4 max-w-2xl text-sm leading-7 text-slate-600 sm:text-base">
                            Lihat jadwal penerbangan yang tersedia, pilih rute terbaik, lalu lakukan booking langsung dari popup form tanpa keluar dari halaman.
                        </p>
                        <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                            <a href="#penerbangan" class="primary-button">Lihat Penerbangan</a>
                            <a href="#pesanan" class="secondary-button">Cek Pesanan Saya</a>
                        </div>
                    </div>

                    <div class="rounded-[28px] border border-slate-200 bg-mist p-6 shadow-[var(--shadow-soft)]">
                        @if ($upcomingBooking)
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <div class="text-sm font-medium text-slate-500">Booking Terdekat</div>
                                    <div class="mt-2 text-2xl font-semibold text-slate-900">
                                        {{ $upcomingBooking->flight->origin }} ke {{ $upcomingBooking->flight->destination }}
                                    </div>
                                    <div class="mt-2 text-sm text-slate-600">
                                        {{ $upcomingBooking->flight->departure_date->format('d M Y') }} • {{ substr($upcomingBooking->flight->departure_time, 0, 5) }} WIB • {{ $upcomingBooking->flight->airline->name }}
                                    </div>
                                </div>
                                <x-status-badge :value="$upcomingBooking->status" />
                            </div>
                            <div class="mt-6 grid gap-3 sm:grid-cols-2">
                                <div class="rounded-2xl border border-slate-200 bg-white p-4">
                                    <div class="text-xs uppercase tracking-[0.18em] text-slate-400">Kode Booking</div>
                                    <div class="mt-2 text-lg font-semibold text-slate-900">{{ $upcomingBooking->booking_code }}</div>
                                </div>
                                <div class="rounded-2xl border border-slate-200 bg-white p-4">
                                    <div class="text-xs uppercase tracking-[0.18em] text-slate-400">Nomor Kursi</div>
                                    <div class="mt-2 text-lg font-semibold text-slate-900">{{ $upcomingBooking->seat_number }}</div>
                                </div>
                            </div>
                        @else
                            <div class="text-sm font-medium text-slate-500">Booking Terdekat</div>
                            <div class="mt-4 text-2xl font-semibold text-slate-900">Belum ada pesanan aktif</div>
                            <p class="mt-3 text-sm leading-7 text-slate-600">Pilih salah satu penerbangan di bawah untuk mulai membuat booking pertama Anda.</p>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        <section class="grid gap-4 sm:grid-cols-2">
            <div class="card-shell p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-sm font-medium text-slate-500">Penerbangan Tersedia</div>
                        <div class="mt-2 text-3xl font-semibold text-slate-900">{{ $flights->count() }}</div>
                        <div class="mt-1 text-xs text-slate-500">Siap dipesan hari ini</div>
                    </div>
                    <div class="rounded-2xl bg-blue-50 p-3 text-blue-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="card-shell p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-sm font-medium text-slate-500">Pesanan Saya</div>
                        <div class="mt-2 text-3xl font-semibold text-slate-900">{{ $bookings->count() }}</div>
                        <div class="mt-1 text-xs text-slate-500">Riwayat booking aktif</div>
                    </div>
                    <div class="rounded-2xl bg-slate-100 p-3 text-slate-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h12m-12 5.25h12m-12 5.25h12M3.75 6.75h.008v.008H3.75V6.75Zm0 5.25h.008v.008H3.75V12Zm0 5.25h.008v.008H3.75v-.008Z" />
                        </svg>
                    </div>
                </div>
            </div>
        </section>

        <section id="penerbangan" class="space-y-4">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-2xl font-semibold tracking-tight text-slate-900">Penerbangan Tersedia</h2>
                    <p class="mt-1 text-sm text-slate-500">Pilih jadwal yang cocok lalu lanjutkan pemesanan dari popup form.</p>
                </div>
                <a href="{{ route('user.dashboard') }}" class="secondary-button">Refresh Jadwal</a>
            </div>

            <div class="table-shell">
                <div class="overflow-x-auto">
                    {{-- Tabel ini menampilkan semua flight yang masih relevan untuk user pesan. --}}
                    <table class="min-w-full divide-y divide-slate-100 text-sm">
                        <thead class="bg-slate-50 text-left text-slate-500">
                            <tr>
                                <th class="px-6 py-4 font-medium">Maskapai</th>
                                <th class="px-6 py-4 font-medium">Flight</th>
                                <th class="px-6 py-4 font-medium">Rute</th>
                                <th class="px-6 py-4 font-medium">Jadwal</th>
                                <th class="px-6 py-4 font-medium">Kursi</th>
                                <th class="px-6 py-4 font-medium">Harga</th>
                                <th class="px-6 py-4 font-medium text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($flights as $flight)
                                <tr>
                                    <td class="px-6 py-4">
                                        <div class="font-semibold text-slate-900">{{ $flight->airline->name }}</div>
                                        <div class="text-xs text-slate-500">{{ $flight->airline->code }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="font-semibold text-slate-900">{{ $flight->flight_number }}</div>
                                        <div class="text-xs text-slate-500">Pilih class saat booking</div>
                                    </td>
                                    <td class="px-6 py-4 text-slate-600">{{ $flight->origin }} -> {{ $flight->destination }}</td>
                                    <td class="px-6 py-4 text-slate-600">
                                        <div>Berangkat: {{ $flight->departure_date->format('d M Y') }} | {{ substr($flight->departure_time, 0, 5) }} WIB</div>
                                        <div class="text-xs text-slate-500">Tiba: {{ $flight->arrival_date->format('d M Y') }} | {{ substr($flight->arrival_time, 0, 5) }} WIB</div>
                                    </td>
                                    <td class="px-6 py-4 text-slate-600">
                                        <div>Total: {{ $flight->available_seats }}</div>
                                        <div class="text-xs text-slate-500">Sisa: {{ $flight->seatsRemaining() }}</div>
                                    </td>
                                    <td class="px-6 py-4 font-medium text-slate-900">Rp {{ number_format((float) $flight->price, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 text-right">
                                        <button
                                            type="button"
                                            {{-- Saat tombol diklik, Alpine akan membuka modal berdasarkan id flight. --}}
                                            @click="openBookingModalById({{ $flight->id }})"
                                            @disabled($flight->seatsRemaining() < 1)
                                            @class([
                                                'rounded-full px-4 py-2 text-xs font-semibold text-white shadow-[var(--shadow-soft)] transition',
                                                'bg-slate-900 hover:bg-slate-800' => $flight->seatsRemaining() > 0,
                                                'cursor-not-allowed bg-slate-300 text-slate-500 shadow-none' => $flight->seatsRemaining() < 1,
                                            ])
                                        >
                                            Pesan
                                        </button>
                                    </td>
                                </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-10 text-center text-slate-500">Belum ada penerbangan yang bisa dipesan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    </table>
                </div>
            </div>
        </section>

        <section id="pesanan" class="space-y-4">
            <div>
                <h2 class="text-2xl font-semibold tracking-tight text-slate-900">Pesanan Saya</h2>
                <p class="mt-1 text-sm text-slate-500">Lihat riwayat booking, status approval, dan buka detail tiap pesanan.</p>
            </div>

            <div class="table-shell">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100 text-sm">
                        <thead class="bg-slate-50 text-left text-slate-500">
                            <tr>
                                <th class="px-6 py-4 font-medium">Kode</th>
                                <th class="px-6 py-4 font-medium">Flight</th>
                                <th class="px-6 py-4 font-medium">Class</th>
                                <th class="px-6 py-4 font-medium">Seat</th>
                                <th class="px-6 py-4 font-medium">Total</th>
                                <th class="px-6 py-4 font-medium">Status</th>
                                <th class="px-6 py-4 font-medium text-right">Detail</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($bookings as $booking)
                                <tr>
                                    <td class="px-6 py-4 font-semibold text-slate-900">{{ $booking->booking_code }}</td>
                                    <td class="px-6 py-4 text-slate-600">
                                        <div>{{ $booking->flight->airline->name }}</div>
                                        <div class="text-xs text-slate-500">{{ $booking->flight->flight_number }}</div>
                                    </td>
                                    <td class="px-6 py-4 text-slate-600">{{ \Illuminate\Support\Str::headline($booking->class) }}</td>
                                    <td class="px-6 py-4 text-slate-600">{{ $booking->seat_number }}</td>
                                    <td class="px-6 py-4 text-slate-600">Rp {{ number_format((float) $booking->total_price, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4"><x-status-badge :value="$booking->status" /></td>
                                    <td class="px-6 py-4 text-right">
                                        <a href="{{ route('user.bookings.show', $booking) }}" class="text-sm font-medium text-blue-600 hover:text-blue-700">Lihat Detail</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-10 text-center text-slate-500">Belum ada booking tersimpan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <div
            {{-- Modal popup booking. Muncul tanpa reload halaman. --}}
            x-show="bookingModalOpen"
            x-transition
            x-cloak
            class="modal-backdrop"
        >
            <div class="modal-shell">
                <div @click.outside="bookingModalOpen = false" class="modal-panel max-w-5xl">
                    <div class="modal-body">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <div class="text-sm font-semibold uppercase tracking-[0.18em] text-blue-600">Booking Penerbangan</div>
                                <h3 class="mt-3 text-2xl font-semibold text-slate-900">Lengkapi data penumpang</h3>
                            </div>
                            <button type="button" @click="bookingModalOpen = false" class="rounded-full border border-slate-200 p-2 text-slate-500 hover:bg-slate-50">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <div class="mt-6 grid gap-6 lg:grid-cols-[1fr_0.8fr]">
                            <form method="POST" action="{{ route('user.bookings.store') }}" class="space-y-4">
                                @csrf
                                {{-- flight_id disimpan tersembunyi karena dipilih dari tombol "Pesan". --}}
                                <input type="hidden" name="flight_id" :value="form.flight_id">

                                <label class="block">
                                    <span class="mb-2 block text-sm font-medium text-slate-700">Nama Penumpang</span>
                                    <input type="text" name="passenger_name" x-model="form.passenger_name" class="form-field">
                                </label>

                                <div class="grid gap-4 sm:grid-cols-2">
                                    <label class="block">
                                        <span class="mb-2 block text-sm font-medium text-slate-700">Email</span>
                                        <input type="email" name="email" x-model="form.email" class="form-field">
                                    </label>
                                    <label class="block">
                                        <span class="mb-2 block text-sm font-medium text-slate-700">Nomor Telepon</span>
                                        <input type="text" name="phone" x-model="form.phone" placeholder="08xxxxxxxxxx" class="form-field">
                                    </label>
                                </div>

                                <div class="grid gap-4 sm:grid-cols-2">
                                    <label class="block">
                                        <span class="mb-2 block text-sm font-medium text-slate-700">Class</span>
                                        <select name="class" x-model="form.class" class="form-field">
                                            <option value="">Pilih class penerbangan</option>
                                            @foreach ($classes as $class)
                                                <option value="{{ $class }}">{{ \Illuminate\Support\Str::headline($class) }}</option>
                                            @endforeach
                                        </select>
                                    </label>
                                    <label class="block">
                                        <span class="mb-2 block text-sm font-medium text-slate-700">Nomor Kursi</span>
                                        <input type="text" name="seat_number" x-model="form.seat_number" placeholder="Contoh: 12A" class="form-field uppercase">
                                    </label>
                                </div>

                                <label class="block">
                                    <span class="mb-2 block text-sm font-medium text-slate-700">Metode Pembayaran</span>
                                    <select name="payment_method" x-model="form.payment_method" @change="syncPaymentChannel()" class="form-field">
                                        <option value="">Pilih metode pembayaran</option>
                                        @foreach ($paymentMethods as $paymentMethod)
                                            <option value="{{ $paymentMethod }}">{{ \Illuminate\Support\Str::headline(str_replace('_', ' ', $paymentMethod)) }}</option>
                                        @endforeach
                                    </select>
                                </label>

                                <label x-show="form.payment_method" x-cloak class="block">
                                    <span class="mb-2 block text-sm font-medium text-slate-700" x-text="paymentChannelLabel()"></span>
                                    <select name="payment_channel" x-model="form.payment_channel" class="form-field">
                                        <option value="" x-text="paymentChannelPlaceholder()"></option>
                                        <template x-for="channel in availablePaymentChannels()" :key="channel.code">
                                            <option :value="channel.code" x-text="channel.label"></option>
                                        </template>
                                    </select>
                                </label>

                                <div x-show="selectedPaymentOption()" x-cloak class="rounded-2xl border border-blue-100 bg-blue-50 px-4 py-4 text-sm text-blue-900">
                                    <div class="font-semibold">Tujuan Pembayaran</div>
                                    <div class="mt-2">
                                        <span x-text="selectedPaymentOption()?.account_name"></span>
                                    </div>
                                    <div class="mt-1 text-base font-semibold tracking-wide" x-text="selectedPaymentOption()?.account_number"></div>
                                </div>

                                <div class="flex flex-col gap-3 pt-2 sm:flex-row">
                                    <button type="button" @click="bookingModalOpen = false" class="flex-1 rounded-2xl border border-slate-200 px-4 py-3 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
                                        Batal
                                    </button>
                                    <button type="submit" class="flex-1 rounded-2xl bg-slate-900 px-4 py-3 text-sm font-semibold text-white shadow-[var(--shadow-soft)] transition hover:bg-slate-800">
                                        Konfirmasi Booking
                                    </button>
                                </div>
                            </form>

                            <div class="rounded-[28px] border border-slate-200 bg-mist p-5">
                                <div class="text-sm font-medium text-slate-500">Ringkasan Penerbangan</div>
                                {{-- Kolom kanan ini membantu user melihat ulang data sebelum submit booking. --}}
                                <div class="mt-4 space-y-4 text-sm text-slate-600" x-show="selectedFlight">
                                    <div>
                                        <div class="font-semibold text-slate-900">Maskapai</div>
                                        <div class="mt-1" x-text="selectedFlight?.airline"></div>
                                    </div>
                                    <div>
                                        <div class="font-semibold text-slate-900">Rute</div>
                                        <div class="mt-1"><span x-text="selectedFlight?.origin"></span> -> <span x-text="selectedFlight?.destination"></span></div>
                                    </div>
                                    <div>
                                        <div class="font-semibold text-slate-900">Jadwal</div>
                                        <div class="mt-1">Berangkat: <span x-text="selectedFlight?.departure_date"></span> | <span x-text="selectedFlight?.departure_time"></span></div>
                                        <div class="mt-1 text-xs text-slate-500">Tiba: <span x-text="selectedFlight?.arrival_date"></span> | <span x-text="selectedFlight?.arrival_time"></span></div>
                                    </div>
                                    <div>
                                        <div class="font-semibold text-slate-900">Sisa Kursi</div>
                                        <div class="mt-1" x-text="selectedFlight?.seats_remaining ?? '-'"></div>
                                    </div>
                                    <div>
                                        <div class="font-semibold text-slate-900">Class</div>
                                        <div class="mt-1" x-text="headline(form.class)"></div>
                                    </div>
                                    <div>
                                        <div class="font-semibold text-slate-900">Pembayaran</div>
                                        <div class="mt-1" x-text="headline(form.payment_method.replaceAll('_', ' '))"></div>
                                        <div class="mt-1 text-xs text-slate-500" x-text="selectedPaymentOption()?.label ?? '-'"></div>
                                    </div>
                                    <div x-show="selectedPaymentOption()">
                                        <div class="font-semibold text-slate-900">Tujuan Pembayaran</div>
                                        <div class="mt-1" x-text="selectedPaymentOption()?.account_name ?? '-'"></div>
                                        <div class="mt-1 text-xs text-slate-500" x-text="selectedPaymentOption()?.account_number ?? '-'"></div>
                                    </div>
                                    <div>
                                        <div class="font-semibold text-slate-900">Nomor Kursi</div>
                                        <div class="mt-1" x-text="form.seat_number || '-'"></div>
                                    </div>
                                    <div>
                                        <div class="font-semibold text-slate-900">Estimasi Total</div>
                                        <div class="mt-1 text-lg font-semibold text-slate-900" x-text="formatCurrency(pricePreview())"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function bookingDashboard(config) {
            return {
                // Daftar flight dari backend disimpan di sini agar bisa dipakai modal.
                flights: config.flights,
                paymentOptions: config.paymentOptions,
                bookingModalOpen: false,
                selectedFlight: null,
                form: {
                    flight_id: config.old.flight_id ?? '',
                    passenger_name: config.old.passenger_name ?? config.user.name,
                    email: config.old.email ?? config.user.email,
                    phone: config.old.phone ?? '',
                    class: config.old.class ?? '',
                    payment_method: config.old.payment_method ?? '',
                    payment_channel: config.old.payment_channel ?? '',
                    seat_number: config.old.seat_number ?? '',
                },
                init() {
                    this.syncPaymentChannel();

                    // Jika sebelumnya form gagal validasi, modal dibuka lagi dengan isi lama.
                    if (config.old.flight_id) {
                        this.openBookingModalById(Number(config.old.flight_id));
                        this.bookingModalOpen = true;
                    }

                    if (config.hasErrors && config.old.flight_id) {
                        this.bookingModalOpen = true;
                    }
                },
                openBookingModal(flight) {
                    // Saat user klik "Pesan", flight yang dipilih disimpan ke state modal.
                    this.selectedFlight = flight;
                    this.form.flight_id = flight.id;
                    this.form.class = config.old.class ?? '';
                    this.form.payment_method = config.old.payment_method ?? '';
                    this.form.payment_channel = config.old.payment_channel ?? '';
                    this.syncPaymentChannel();
                    this.bookingModalOpen = true;
                },
                openBookingModalById(flightId) {
                    // Cari detail flight berdasarkan id lalu teruskan ke fungsi pembuka modal.
                    const flight = this.flights.find((item) => item.id === flightId);
                    if (!flight) return;
                    this.openBookingModal(flight);
                },
                availablePaymentChannels() {
                    const channels = this.paymentOptions[this.form.payment_method] ?? {};

                    return Object.entries(channels).map(([code, detail]) => ({
                        code,
                        ...detail,
                    }));
                },
                selectedPaymentOption() {
                    return (this.paymentOptions[this.form.payment_method] ?? {})[this.form.payment_channel] ?? null;
                },
                syncPaymentChannel() {
                    const channels = this.availablePaymentChannels();

                    if (!channels.length) {
                        this.form.payment_channel = '';
                        return;
                    }

                    const isCurrentValid = channels.some((channel) => channel.code === this.form.payment_channel);

                    if (!isCurrentValid) {
                        this.form.payment_channel = '';
                    }
                },
                paymentChannelLabel() {
                    return this.form.payment_method === 'bank_transfer' ? 'Pilih Bank Tujuan' : 'Pilih E-Wallet Tujuan';
                },
                paymentChannelPlaceholder() {
                    return this.form.payment_method === 'bank_transfer' ? 'Pilih bank yang ingin digunakan' : 'Pilih e-wallet yang ingin digunakan';
                },
                pricePreview() {
                    // Hitung estimasi harga langsung di browser saat user ganti class.
                    if (!this.selectedFlight) return 0;
                    const multiplier = {
                        economy: 1,
                        business: 1.45,
                        first: 1.9,
                    };

                    return this.selectedFlight.price * (multiplier[this.form.class] ?? 1);
                },
                headline(value) {
                    // Mengubah text kecil seperti "economy" menjadi "Economy".
                    if (!value) return '-';
                    return value.charAt(0).toUpperCase() + value.slice(1);
                },
                formatCurrency(value) {
                    // Mengubah angka biasa menjadi format rupiah yang enak dibaca user.
                    return new Intl.NumberFormat('id-ID', {
                        style: 'currency',
                        currency: 'IDR',
                        maximumFractionDigits: 0,
                    }).format(value || 0);
                },
            };
        }
    </script>
@endpush
