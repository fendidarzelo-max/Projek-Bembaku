@extends('layouts.app')
@section('title', 'Detail Pesanan ' . $order->order_code)
@section('content')
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 sm:p-8 space-y-6">
    <!-- Top Header -->
    <div class="border-b border-gray-100 pb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <div class="flex flex-wrap items-center gap-2.5">
                <h2 class="text-xl sm:text-2xl font-extrabold text-brand-900 flex items-center gap-2">
                    <i data-lucide="receipt" class="w-6 h-6 text-emerald-700"></i>
                    Pesanan <span class="font-mono">{{ $order->order_code }}</span>
                </h2>
                @include('orders._badge', ['status' => $order->status])
            </div>
            <p class="text-xs text-gray-500 mt-1">
                Dibuat pada {{ $order->ordered_at?->format('d/m/Y H:i') }} &bull; Pembeli: <strong class="text-gray-800">{{ $order->buyer?->name ?? '-' }}</strong>
            </p>
        </div>

        <div class="flex items-center gap-2 no-print">
            <button type="button" onclick="window.print()"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-gray-200 hover:bg-gray-100 text-gray-700 text-xs font-semibold transition">
                <i data-lucide="printer" class="w-3.5 h-3.5"></i> Cetak Nota
            </button>
            <a href="{{ route('orders.index') }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold transition">
                &larr; Riwayat
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Left Column: Items, Stepper & Timeline -->
        <div class="lg:col-span-7 space-y-6">
            <!-- Items Table -->
            <div class="rounded-2xl border border-gray-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs sm:text-sm">
                        <thead class="bg-brand-900 text-white text-xs font-bold uppercase tracking-wider">
                            <tr>
                                <th class="py-3 px-4">Produk</th>
                                <th class="py-3 px-4">Penjual</th>
                                <th class="py-3 px-4 text-right">Jumlah</th>
                                <th class="py-3 px-4 text-right">Harga / kg</th>
                                <th class="py-3 px-4 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                        @foreach ($order->items as $i)
                            <tr>
                                <td class="py-3.5 px-4 font-bold text-gray-900">
                                    {{ $i->product?->name ?? '-' }}
                                    @if ($i->product)
                                        <span class="ml-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">Grade {{ $i->product->grade }}</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-gray-600">{{ $i->product?->seller?->name ?? '-' }}</td>
                                <td class="py-3.5 px-4 text-right font-mono">{{ number_format($i->quantity_kg, 0, ',', '.') }} kg</td>
                                <td class="py-3.5 px-4 text-right font-mono">Rp {{ number_format($i->price_per_kg, 0, ',', '.') }}</td>
                                <td class="py-3.5 px-4 text-right font-mono font-bold text-brand-900">Rp {{ number_format($i->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                        <tfoot class="bg-gray-50 border-t border-gray-200">
                            <tr>
                                <th colspan="4" class="py-3.5 px-4 text-right text-sm font-extrabold text-gray-700">Total Tagihan</th>
                                <th class="py-3.5 px-4 text-right text-lg font-black font-mono text-brand-900">
                                    Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                </th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Visual Stepper (Figma Screen 4 & 5) -->
            @php
                $stepIndex = match ($order->status) {
                    'menunggu'   => 1,
                    'dibayar'    => 2,
                    'dikirim'    => 3,
                    'selesai'    => 4,
                    default      => 0,
                };
            @endphp
            <div class="bg-gray-50 rounded-2xl p-5 border border-gray-200 space-y-4">
                <h3 class="text-sm font-extrabold text-brand-900 flex items-center gap-2">
                    <i data-lucide="route" class="w-4 h-4 text-emerald-700"></i>
                    Linimasa Status Pesanan
                </h3>

                @if ($order->status === 'dibatalkan')
                    <div class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs font-semibold flex items-center gap-2">
                        <i data-lucide="x-circle" class="w-4 h-4 text-red-600"></i>
                        Pesanan ini telah dibatalkan sebelum pembayaran.
                    </div>
                @else
                    <div class="space-y-3 text-xs">
                        <div class="flex items-start gap-3">
                            <span class="w-6 h-6 rounded-full bg-emerald-600 text-white flex items-center justify-center font-bold shrink-0">✓</span>
                            <div>
                                <p class="font-bold text-gray-900">1. Pesanan Dibuat</p>
                                <p class="text-gray-500">{{ $order->ordered_at?->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <span class="w-6 h-6 rounded-full flex items-center justify-center font-bold shrink-0 {{ $stepIndex >= 2 ? 'bg-emerald-600 text-white' : 'bg-amber-500 text-white animate-pulse' }}">
                                {{ $stepIndex >= 2 ? '✓' : '2' }}
                            </span>
                            <div>
                                <p class="font-bold {{ $stepIndex >= 2 ? 'text-gray-900' : 'text-amber-800' }}">2. Pembayaran</p>
                                @if ($order->payment && $order->payment->status === 'berhasil')
                                    <p class="text-emerald-700 font-medium">Lunas via {{ $order->payment->method }} &bull; {{ $order->payment->paid_at?->format('d/m/Y H:i') }}</p>
                                @else
                                    <p class="text-amber-700">Menunggu konfirmasi pembayaran pembeli</p>
                                @endif
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <span class="w-6 h-6 rounded-full flex items-center justify-center font-bold shrink-0 {{ $stepIndex >= 3 ? 'bg-emerald-600 text-white' : 'bg-gray-200 text-gray-500' }}">
                                {{ $stepIndex >= 3 ? '✓' : '3' }}
                            </span>
                            <div>
                                <p class="font-bold {{ $stepIndex >= 3 ? 'text-gray-900' : 'text-gray-400' }}">3. Pengiriman Ekspedisi</p>
                                @if ($order->shipment)
                                    <p class="text-indigo-700 font-medium">
                                        {{ $order->shipment->courier }}{{ $order->shipment->tracking_no ? ' • Resi: ' . $order->shipment->tracking_no : '' }}
                                    </p>
                                @else
                                    <p class="text-gray-400">Menunggu penjual mengirim barang</p>
                                @endif
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <span class="w-6 h-6 rounded-full flex items-center justify-center font-bold shrink-0 {{ $stepIndex >= 4 ? 'bg-emerald-600 text-white' : 'bg-gray-200 text-gray-500' }}">
                                {{ $stepIndex >= 4 ? '✓' : '4' }}
                            </span>
                            <div>
                                <p class="font-bold {{ $stepIndex >= 4 ? 'text-gray-900' : 'text-gray-400' }}">4. Diterima &amp; Selesai</p>
                                @if ($order->shipment?->delivered_at)
                                    <p class="text-emerald-700 font-medium">Diterima pada {{ $order->shipment->delivered_at->format('d/m/Y H:i') }}</p>
                                @else
                                    <p class="text-gray-400">Menunggu konfirmasi penerimaan pembeli</p>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Right Column: Action Panels (Pay / Ship / Receive) -->
        <div class="lg:col-span-5 space-y-4 no-print">
            {{-- Pembeli / Admin: Pembayaran QRIS / Transfer Bank / E-Wallet --}}
            @if (($isBuyer || $isAdmin) && $order->status === 'menunggu')
                <div class="bg-gray-50 rounded-2xl p-5 border border-gray-200 space-y-4">
                    <div>
                        <h3 class="text-base font-extrabold text-brand-900 flex items-center gap-2">
                            <i data-lucide="shield-check" class="w-5 h-5 text-emerald-700"></i>
                            Konfirmasi Pembayaran
                        </h3>
                        <p class="text-[11px] text-gray-500 mt-0.5">Pilih metode pembayaran lalu konfirmasi pesanan Anda.</p>
                    </div>

                    <form method="POST" action="{{ route('orders.pay', $order) }}" class="space-y-4">
                        @csrf
                        <input type="hidden" name="method" id="pay-method-input" value="QRIS">

                        <!-- Method Tabs -->
                        <div class="grid grid-cols-3 gap-2">
                            <button type="button" onclick="selectPayTab('QRIS')" id="tab-btn-qris"
                                    class="pay-tab-btn p-2.5 rounded-xl border-2 border-emerald-600 bg-emerald-50 text-emerald-900 font-bold text-xs flex flex-col items-center gap-1 transition">
                                <i data-lucide="qr-code" class="w-4 h-4 text-emerald-700"></i>
                                <span>QRIS</span>
                            </button>
                            <button type="button" onclick="selectPayTab('Transfer Bank')" id="tab-btn-bank"
                                    class="pay-tab-btn p-2.5 rounded-xl border border-gray-200 bg-white text-gray-700 font-bold text-xs flex flex-col items-center gap-1 transition">
                                <i data-lucide="landmark" class="w-4 h-4 text-gray-600"></i>
                                <span>Transfer Bank</span>
                            </button>
                            <button type="button" onclick="selectPayTab('E-Wallet')" id="tab-btn-ewallet"
                                    class="pay-tab-btn p-2.5 rounded-xl border border-gray-200 bg-white text-gray-700 font-bold text-xs flex flex-col items-center gap-1 transition">
                                <i data-lucide="smartphone" class="w-4 h-4 text-gray-600"></i>
                                <span>E-Wallet</span>
                            </button>
                        </div>

                        <!-- Panel 1: QRIS -->
                        <div id="panel-qris" class="bg-white rounded-xl border border-gray-200 p-4 text-center space-y-2.5">
                            <img src="{{ asset('img/qris_code.jpg') }}" alt="QRIS TEMBAKU" class="w-40 h-auto mx-auto rounded-xl border border-gray-100 shadow-sm">
                            <p class="text-[11px] font-bold text-gray-800">Scan QRIS untuk membayar Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                            <p class="text-[10px] text-amber-700 bg-amber-50 border border-amber-200 rounded-full px-3 py-1 inline-block font-mono font-semibold">
                                Batas Waktu: <span id="qris-countdown">15:00</span>
                            </p>
                        </div>

                        <!-- Panel 2: Transfer Bank -->
                        <div id="panel-bank" class="hidden bg-white rounded-xl border border-gray-200 p-4 space-y-3 text-xs">
                            <p class="font-bold text-gray-700">Virtual Account Bank:</p>
                            <div class="grid grid-cols-4 gap-1.5">
                                @foreach (['BCA', 'Mandiri', 'BRI', 'BNI'] as $bank)
                                    <button type="button" onclick="selectBankVA('{{ $bank }}', this)"
                                            class="bank-btn py-1.5 rounded-lg border text-[11px] font-bold {{ $loop->first ? 'border-emerald-600 bg-emerald-50 text-emerald-800' : 'border-gray-200 text-gray-600' }}">
                                        {{ $bank }}
                                    </button>
                                @endforeach
                            </div>
                            <div class="p-3 rounded-lg bg-gray-50 border border-gray-200 flex items-center justify-between gap-2">
                                <div>
                                    <span class="text-[10px] text-gray-400 font-semibold" id="va-label">VA BCA</span>
                                    <p class="font-mono font-extrabold text-brand-900 text-sm" id="va-code">8029 9821 0039 1284</p>
                                </div>
                                <button type="button" onclick="copyVA()" class="px-2.5 py-1 rounded bg-emerald-100 text-emerald-800 font-bold text-[11px]">Salin</button>
                            </div>
                        </div>

                        <!-- Panel 3: E-Wallet -->
                        <div id="panel-ewallet" class="hidden bg-white rounded-xl border border-gray-200 p-4 space-y-2 text-xs">
                            <p class="font-bold text-gray-700">Dompet Digital Tersedia:</p>
                            <div class="grid grid-cols-2 gap-2">
                                @foreach (['DANA', 'OVO', 'GoPay', 'ShopeePay'] as $ew)
                                    <div class="p-2.5 rounded-lg border border-gray-200 bg-gray-50 flex items-center justify-between">
                                        <span class="font-bold text-gray-800">{{ $ew }}</span>
                                        <span class="text-[10px] text-emerald-700 font-semibold">Aktif</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <button type="submit"
                                class="w-full py-3 px-4 rounded-xl bg-emerald-700 hover:bg-emerald-600 text-white font-extrabold text-xs shadow-md transition flex items-center justify-center gap-2">
                            <i data-lucide="check-check" class="w-4 h-4"></i>
                            <span>Konfirmasi Pembayaran Sekarang</span>
                        </button>
                        <p class="text-[11px] text-gray-500 text-center">Simulasi pembayaran (stok batch FIFO langsung terpotong).</p>
                    </form>

                    <form method="POST" action="{{ route('orders.cancel', $order) }}" onsubmit="return confirm('Batalkan pesanan ini?')">
                        @csrf
                        <button type="submit"
                                class="w-full py-2.5 px-4 rounded-xl border border-red-200 text-red-600 hover:bg-red-50 text-xs font-bold transition">
                            Batalkan Pesanan
                        </button>
                    </form>
                </div>
            @endif

            {{-- Penjual / Admin: Kirim Pesanan --}}
            @if (($isSeller || $isAdmin) && $order->status === 'dibayar')
                <div class="bg-gray-50 rounded-2xl p-5 border border-gray-200 space-y-4">
                    <h3 class="text-base font-extrabold text-brand-900 flex items-center gap-2">
                        <i data-lucide="truck" class="w-5 h-5 text-indigo-700"></i>
                        Kirim Pesanan
                    </h3>
                    <form method="POST" action="{{ route('orders.ship', $order) }}" class="space-y-3">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Ekspedisi / Armada <span class="text-red-500">*</span></label>
                            <input type="text" name="courier" value="{{ old('courier') }}" required placeholder="Contoh: JNE Trucking / J&T Cargo"
                                   class="w-full px-3.5 py-2 text-xs bg-white border {{ $errors->has('courier') ? 'border-red-500' : 'border-gray-200' }} rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-600">
                            @error('courier')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">No. Resi (opsional)</label>
                            <input type="text" name="tracking_no" value="{{ old('tracking_no') }}" placeholder="Contoh: RESI12345678"
                                   class="w-full px-3.5 py-2 text-xs bg-white border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-600">
                        </div>
                        <button type="submit"
                                class="w-full py-2.5 px-4 rounded-xl bg-indigo-700 hover:bg-indigo-600 text-white text-xs font-bold shadow transition">
                            Tandai Sudah Dikirim
                        </button>
                    </form>
                </div>
            @endif

            {{-- Pembeli / Admin: Konfirmasi Terima --}}
            @if (($isBuyer || $isAdmin) && $order->status === 'dikirim')
                <div class="bg-emerald-50 rounded-2xl p-5 border border-emerald-200 space-y-3">
                    <h3 class="text-base font-extrabold text-brand-900 flex items-center gap-2">
                        <i data-lucide="package-check" class="w-5 h-5 text-emerald-700"></i>
                        Konfirmasi Penerimaan
                    </h3>
                    <p class="text-xs text-emerald-900">Klik tombol di bawah ini apabila barang tembakau telah tiba dengan selamat di gudang.</p>
                    <form method="POST" action="{{ route('orders.receive', $order) }}" onsubmit="return confirm('Konfirmasi barang sudah diterima?')">
                        @csrf
                        <button type="submit"
                                class="w-full py-3 px-4 rounded-xl bg-emerald-700 hover:bg-emerald-600 text-white text-xs font-extrabold shadow transition">
                            Barang Sudah Diterima
                        </button>
                    </form>
                </div>
            @endif

            {{-- Info ringkas bila sudah selesai/dibatalkan --}}
            @if ($order->status === 'selesai')
                <div class="p-5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs space-y-1">
                    <p class="font-extrabold text-sm flex items-center gap-1.5">
                        <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600"></i>
                        Transaksi Selesai
                    </p>
                    <p>Pesanan sudah dibayar, dikirim, dan dikonfirmasi diterima oleh pembeli.</p>
                </div>

                @if ($isBuyer || $isAdmin)
                    @php $existingReviews = $order->reviews?->keyBy('product_id') ?? collect(); @endphp
                    <div class="bg-gray-50 rounded-2xl p-5 border border-gray-200 space-y-4">
                        <h3 class="text-base font-extrabold text-brand-900 flex items-center gap-2">
                            <i data-lucide="star" class="w-5 h-5 text-amber-500"></i>
                            Beri Penilaian Bintang
                        </h3>

                        @foreach ($order->items as $item)
                            @php
                                $rev = $existingReviews->get($item->product_id);
                                $currentStar = (int) ($rev?->rating ?? 5);
                            @endphp
                            <form method="POST" action="{{ route('orders.review', $order) }}" class="bg-white rounded-xl p-4 border border-gray-200 space-y-3">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $item->product_id }}">
                                <input type="hidden" name="rating" id="rating-input-{{ $item->product_id }}" value="{{ $currentStar }}">

                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-bold text-brand-900">{{ $item->product?->name ?? 'Produk' }}</span>
                                    @if ($rev)
                                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800">Sudah Dinilai</span>
                                    @endif
                                </div>

                                <div class="flex items-center gap-1" data-star-group="{{ $item->product_id }}">
                                    @for ($s = 1; $s <= 5; $s++)
                                        <button type="button" onclick="setOrderRating({{ $item->product_id }}, {{ $s }})"
                                                data-star="{{ $s }}"
                                                class="p-0.5 transition transform hover:scale-110">
                                            <svg class="w-6 h-6 {{ $s <= $currentStar ? 'text-amber-400 fill-amber-400' : 'text-gray-300 fill-gray-300' }}" viewBox="0 0 20 20" fill="currentColor">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.967a1 1 0 00.95.69h4.172c.969 0 1.371 1.24.588 1.81l-3.375 2.452a1 1 0 00-.364 1.118l1.287 3.967c.3.921-.755 1.688-1.54 1.118l-3.375-2.452a1 1 0 00-1.175 0l-3.375 2.452c-.784.57-1.838-.197-1.539-1.118l1.287-3.967a1 1 0 00-.364-1.118L2.05 9.394c-.783-.57-.38-1.81.588-1.81h4.172a1 1 0 00.95-.69l1.286-3.967z"/>
                                            </svg>
                                        </button>
                                    @endfor
                                    <span id="rating-label-{{ $item->product_id }}" class="ml-2 text-xs font-bold text-amber-700">{{ $currentStar }}/5</span>
                                </div>

                                <textarea name="comment" rows="2" placeholder="Tulis ulasan kualitas tembakau (opsional)..."
                                          class="w-full px-3 py-2 text-xs bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:bg-white">{{ old('comment', $rev?->comment) }}</textarea>

                                <button type="submit"
                                        class="w-full py-2 px-3 rounded-lg bg-amber-500 hover:bg-amber-400 text-brand-950 font-extrabold text-xs transition">
                                    {{ $rev ? 'Perbarui Penilaian' : 'Kirim Penilaian' }}
                                </button>
                            </form>
                        @endforeach
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function selectPayTab(method) {
        document.getElementById('pay-method-input').value = method;
        const panels = {
            'QRIS': 'panel-qris',
            'Transfer Bank': 'panel-bank',
            'E-Wallet': 'panel-ewallet',
        };
        const btns = {
            'QRIS': 'tab-btn-qris',
            'Transfer Bank': 'tab-btn-bank',
            'E-Wallet': 'tab-btn-ewallet',
        };

        Object.values(panels).forEach(id => document.getElementById(id)?.classList.add('hidden'));
        Object.values(btns).forEach(id => {
            const el = document.getElementById(id);
            if (!el) return;
            el.classList.remove('border-2', 'border-emerald-600', 'bg-emerald-50', 'text-emerald-900');
            el.classList.add('border', 'border-gray-200', 'bg-white', 'text-gray-700');
        });

        document.getElementById(panels[method])?.classList.remove('hidden');
        const activeBtn = document.getElementById(btns[method]);
        if (activeBtn) {
            activeBtn.classList.remove('border', 'border-gray-200', 'bg-white', 'text-gray-700');
            activeBtn.classList.add('border-2', 'border-emerald-600', 'bg-emerald-50', 'text-emerald-900');
        }
    }

    function selectBankVA(bank, btn) {
        const codes = {
            'BCA': '8029 9821 0039 1284',
            'Mandiri': '8901 0041 7721 5509',
            'BRI': '8881 0293 8475 1102',
            'BNI': '8277 0091 2234 8810',
        };
        document.getElementById('va-label').textContent = 'VA ' + bank;
        document.getElementById('va-code').textContent = codes[bank] || codes['BCA'];
        document.querySelectorAll('.bank-btn').forEach(b => {
            b.classList.remove('border-emerald-600', 'bg-emerald-50', 'text-emerald-800');
            b.classList.add('border-gray-200', 'text-gray-600');
        });
        btn.classList.remove('border-gray-200', 'text-gray-600');
        btn.classList.add('border-emerald-600', 'bg-emerald-50', 'text-emerald-800');
    }

    function copyVA() {
        const num = document.getElementById('va-code').textContent.replace(/\s+/g, '');
        navigator.clipboard?.writeText(num);
    }

    const cdEl = document.getElementById('qris-countdown');
    if (cdEl) {
        let sec = 15 * 60;
        setInterval(() => {
            if (sec > 0) sec--;
            const m = String(Math.floor(sec / 60)).padStart(2, '0');
            const s = String(sec % 60).padStart(2, '0');
            cdEl.textContent = m + ':' + s;
        }, 1000);
    }

    function setOrderRating(productId, val) {
        document.getElementById('rating-input-' + productId).value = val;
        document.getElementById('rating-label-' + productId).textContent = val + '/5';
        const group = document.querySelector('[data-star-group="' + productId + '"]');
        if (!group) return;
        group.querySelectorAll('button[data-star]').forEach(btn => {
            const star = Number(btn.getAttribute('data-star'));
            const svg = btn.querySelector('svg');
            if (!svg) return;
            if (star <= val) {
                svg.classList.remove('text-gray-300', 'fill-gray-300');
                svg.classList.add('text-amber-400', 'fill-amber-400');
            } else {
                svg.classList.remove('text-amber-400', 'fill-amber-400');
                svg.classList.add('text-gray-300', 'fill-gray-300');
            }
        });
    }
</script>
@endpush
