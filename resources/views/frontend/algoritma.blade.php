@extends('frontend.layouts.master')

@section('content')
<div class="flex flex-col w-full min-h-screen bg-surface-container-lowest pt-28 pb-16">
    <div class="max-w-5xl mx-auto px-6 w-full space-y-10">

        <!-- Header -->
        <div class="text-center max-w-2xl mx-auto">
            <span class="px-4 py-1.5 rounded-full bg-primary/10 text-primary font-label-md text-label-md uppercase tracking-wider font-bold">
                Data Real-Time Database Klinik
            </span>
            <h1 class="text-display-sm md:text-display-md font-display-md text-on-surface mt-3">
                Sistem Cerdas &amp; Analitik Layanan Klinik
            </h1>
            <p class="text-body-lg text-on-surface-variant mt-2">
                Penerapan algoritma rekomendasi, pencarian anti-typo, dan estimasi waktu tunggu antrean menggunakan data asli dari database Klinik Pratama Trias Medika lengkap dengan rincian proses perhitungannya.
            </p>
        </div>

        <!-- Ringkasan Data Live Database -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="p-4 rounded-2xl bg-surface-container-low border border-outline-variant/30">
                <div class="text-xs text-on-surface-variant">Total Layanan (DB)</div>
                <div class="text-2xl font-bold text-primary mt-1">{{ $layanans->count() }}</div>
            </div>
            <div class="p-4 rounded-2xl bg-surface-container-low border border-outline-variant/30">
                <div class="text-xs text-on-surface-variant">Total Dokter (DB)</div>
                <div class="text-2xl font-bold text-primary mt-1">{{ $dokters->count() }}</div>
            </div>
            <div class="p-4 rounded-2xl bg-surface-container-low border border-outline-variant/30">
                <div class="text-xs text-on-surface-variant">Antrean Hari Ini ({{ $hariIni }})</div>
                <div class="text-2xl font-bold text-primary mt-1">{{ $antreanHariIni }} Pasien</div>
            </div>
            <div class="p-4 rounded-2xl bg-surface-container-low border border-outline-variant/30">
                <div class="text-xs text-on-surface-variant">Dokter Bertugas ({{ $hariIni }})</div>
                <div class="text-2xl font-bold text-primary mt-1">{{ $jumlahDokterAktif }} Dokter</div>
            </div>
        </div>

        <!-- ===================================================================== -->
        <!-- 1. ALGORITMA REKOMENDASI: WEIGHTED SCORING + KNOWLEDGE-BASED          -->
        <!-- ===================================================================== -->
        <section class="bg-surface-container-lowest border border-outline-variant/40 rounded-2xl p-6 md:p-8 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-primary">1. Algoritma Rekomendasi (Knowledge-Based &amp; Weighted Scoring)</span>
                    <h2 class="text-title-lg font-bold text-on-surface mt-1">Rekomendasi Layanan Klinik Sesuai Kebutuhan &amp; Anggaran</h2>
                </div>
                <span class="px-3 py-1 rounded-lg bg-surface-container-low text-xs font-mono text-on-surface-variant">
                    Rumus: Skor = Σ (Bobot × Nilai)
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-5">
                <div>
                    <label class="block text-label-md font-semibold text-on-surface mb-1">Kebutuhan / Poli Tujuan (DB)</label>
                    <select id="wsKeluhan" class="w-full h-11 px-3 rounded-xl bg-surface-container-low text-on-surface text-sm">
                        @foreach($spesialisasis as $spes)
                            <option value="{{ $spes->nama_spesialisasi }}">{{ $spes->nama_spesialisasi }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-label-md font-semibold text-on-surface mb-1">Anggaran Maksimal (Rp)</label>
                    <input type="number" id="wsBudget" value="150000" step="10000" class="w-full h-11 px-3 rounded-xl bg-surface-container-low text-on-surface text-sm">
                </div>
                <div>
                    <label class="block text-label-md font-semibold text-on-surface mb-1">Prioritas Kriteria</label>
                    <select id="wsPrioritas" class="w-full h-11 px-3 rounded-xl bg-surface-container-low text-on-surface text-sm">
                        <option value="seimbang">Seimbang (Kecocokan 50%, Harga 30%, Durasi 20%)</option>
                        <option value="hemat">Hemat Biaya (Kecocokan 40%, Harga 45%, Durasi 15%)</option>
                        <option value="cepat">Cepat Selesai (Kecocokan 45%, Harga 15%, Durasi 40%)</option>
                    </select>
                </div>
            </div>

            <button type="button" onclick="hitungWeightedScoring()" class="px-6 py-3 rounded-xl bg-primary text-on-primary font-bold text-sm hover:bg-primary-container transition-all cursor-pointer">
                Hitung Rekomendasi dari Data Layanan Asli
            </button>

            <div id="wsResultBox" class="mt-6 p-5 rounded-xl bg-surface-container-low border border-outline-variant/40 space-y-4">
                <div id="wsSummary" class="p-4 rounded-xl bg-primary/10 border border-primary/20 text-on-surface"></div>
                <div>
                    <h3 class="text-sm font-bold text-on-surface mb-2">Rincian Proses Perhitungan (Sumber: Tabel `layanans` &amp; `spesialisasis`):</h3>
                    <div id="wsFormulaInfo" class="text-xs font-mono bg-surface-container-lowest p-3 rounded-lg border border-outline-variant/30 mb-3 text-on-surface-variant"></div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="border-b border-outline-variant/40 text-on-surface-variant">
                                    <th class="py-2 px-3">Layanan Asli (DB)</th>
                                    <th class="py-2 px-3">Tarif Asli</th>
                                    <th class="py-2 px-3">Skor Poli (x₁)</th>
                                    <th class="py-2 px-3">Skor Harga (x₂)</th>
                                    <th class="py-2 px-3">Skor Durasi (x₃)</th>
                                    <th class="py-2 px-3">Substitusi Rumus</th>
                                    <th class="py-2 px-3 font-bold text-primary">Skor Akhir</th>
                                </tr>
                            </thead>
                            <tbody id="wsTableBody" class="divide-y divide-outline-variant/20"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===================================================================== -->
        <!-- 2. ALGORITMA JARAK / KEMIRIPAN: LEVENSHTEIN DISTANCE                  -->
        <!-- ===================================================================== -->
        <section class="bg-surface-container-lowest border border-outline-variant/40 rounded-2xl p-6 md:p-8 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-primary">2. Algoritma Jarak / Kemiripan (Levenshtein Distance)</span>
                    <h2 class="text-title-lg font-bold text-on-surface mt-1">Pencarian Pintar Anti-Typo Data Dokter &amp; Layanan</h2>
                </div>
                <span class="px-3 py-1 rounded-lg bg-surface-container-low text-xs font-mono text-on-surface-variant">
                    Operasi: Substitusi, Insersi, Delesi
                </span>
            </div>

            <div class="flex flex-col sm:flex-row gap-3 mb-4">
                <input type="text" id="levInput" value="Dokter Gigii" placeholder="Coba ketik salah eja nama dokter / spesialisasi / layanan..." class="flex-1 h-11 px-4 rounded-xl bg-surface-container-low text-on-surface text-sm">
                <button type="button" onclick="hitungLevenshtein()" class="px-6 py-3 rounded-xl bg-primary text-on-primary font-bold text-sm hover:bg-primary-container transition-all cursor-pointer">
                    Cari &amp; Hitung Jarak Edit
                </button>
            </div>

            <div id="levResultBox" class="mt-6 p-5 rounded-xl bg-surface-container-low border border-outline-variant/40 space-y-4">
                <div id="levSummary" class="p-4 rounded-xl bg-primary/10 border border-primary/20 text-on-surface"></div>
                <div>
                    <h3 class="text-sm font-bold text-on-surface mb-2">Tabel Perbandingan Jarak Levenshtein (Sumber: Tabel `dokters`, `spesialisasis`, `layanans`):</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="border-b border-outline-variant/40 text-on-surface-variant">
                                    <th class="py-2 px-3">Kata Input</th>
                                    <th class="py-2 px-3">Data Asli Database</th>
                                    <th class="py-2 px-3">Panjang String (m vs n)</th>
                                    <th class="py-2 px-3">Jarak Edit (Distance)</th>
                                    <th class="py-2 px-3">Rumus &amp; Persentase Kemiripan</th>
                                </tr>
                            </thead>
                            <tbody id="levTableBody" class="divide-y divide-outline-variant/20"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===================================================================== -->
        <!-- 3. ALGORITMA ANTREAN: LITTLE'S LAW (DATA LIVE JANJI TEMU HARI INI)    -->
        <!-- ===================================================================== -->
        <section class="bg-surface-container-lowest border border-outline-variant/40 rounded-2xl p-6 md:p-8 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-primary">3. Algoritma Teori Antrean (Little's Law — Data Live Hari Ini)</span>
                    <h2 class="text-title-lg font-bold text-on-surface mt-1">Estimasi Waktu Tunggu Antrean Klinik Real-Time</h2>
                </div>
                <span class="px-3 py-1 rounded-lg bg-surface-container-low text-xs font-mono text-on-surface-variant">
                    Rumus: W = L / λ
                </span>
            </div>

            <div class="p-3 mb-5 rounded-xl bg-primary/5 border border-primary/20 text-xs text-on-surface-variant">
                <strong>Sumber Data Real-Time ({{ $hariIni }}):</strong> Sistem membaca otomatis <strong>{{ $antreanHariIni }} antrean aktif hari ini</strong> dari tabel <code>janji_temus</code> (total riwayat: {{ $totalSemuaAntrean }} janji temu) dan <strong>{{ $jumlahDokterAktif }} dokter bertugas</strong> dari tabel <code>jadwals</code>. Anda juga dapat mengubah angkanya di bawah untuk menguji skenario kepadatan lain.
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-5">
                <div>
                    <label class="block text-label-md font-semibold text-on-surface mb-1">Antrean Aktif Hari Ini (L)</label>
                    <input type="number" id="llAntrean" value="{{ $antreanHariIni }}" min="0" max="100" class="w-full h-11 px-3 rounded-xl bg-surface-container-low text-on-surface text-sm">
                </div>
                <div>
                    <label class="block text-label-md font-semibold text-on-surface mb-1">Rata-rata Waktu Periksa / Pasien (Wₛ Menit)</label>
                    <input type="number" id="llDurasi" value="12" min="3" max="60" class="w-full h-11 px-3 rounded-xl bg-surface-container-low text-on-surface text-sm">
                </div>
                <div>
                    <label class="block text-label-md font-semibold text-on-surface mb-1">Dokter Bertugas Hari Ini (c)</label>
                    <input type="number" id="llDokter" value="{{ $jumlahDokterAktif }}" min="1" max="20" class="w-full h-11 px-3 rounded-xl bg-surface-container-low text-on-surface text-sm">
                </div>
            </div>

            <button type="button" onclick="hitungLittlesLaw()" class="px-6 py-3 rounded-xl bg-primary text-on-primary font-bold text-sm hover:bg-primary-container transition-all cursor-pointer">
                Hitung Ulang Estimasi Waktu Tunggu
            </button>

            <div id="llResultBox" class="mt-6 p-5 rounded-xl bg-surface-container-low border border-outline-variant/40 space-y-4">
                <div id="llSummary" class="p-4 rounded-xl bg-primary/10 border border-primary/20 text-on-surface"></div>
                <div id="llSteps" class="text-xs font-mono bg-surface-container-lowest p-4 rounded-xl border border-outline-variant/30 space-y-2 text-on-surface"></div>
            </div>
        </section>

    </div>
</div>

@php
    $dbLayanans = $layanans->map(function($item) {
        $nama = strtolower($item->nama_layanan ?? '');
        $tarifAsli = (int) ($item->estimasi_biaya ?? $item->harga ?? 0);

        return [
            'nama' => $item->nama_layanan,
            'harga' => $tarifAsli,
            'durasi' => str_contains($nama, 'gigi') ? 25 : 15
        ];
    })->values();

    $dbKamus = $dokters->pluck('nama_dokter')
        ->merge($dokters->pluck('spesialisasi'))
        ->merge($spesialisasis->pluck('nama_spesialisasi'))
        ->merge($layanans->pluck('nama_layanan'))
        ->filter()
        ->unique()
        ->values();
@endphp

<script>
const layananData = @json($dbLayanans);
const kamusKlinik = @json($dbKamus);
const jadwalUrlBase = "{{ route('jadwal') }}";
const bookingUrl = "{{ route('booking.create') }}";

// Helper pencocokan nama layanan DB dengan pilihan spesialisasi DB
function cocokkanLayanan(namaLayanan, targetSpesialisasi) {
    const nama = namaLayanan.toLowerCase();
    const cleanTarget = targetSpesialisasi
        .toLowerCase()
        .replace(/dokter|poli|spesialis/g, '')
        .trim();

    if (!cleanTarget) return false;

    const keywords = cleanTarget.split(/[\s\/&,]+/).filter(w => w.length > 2);
    if (keywords.some(kw => nama.includes(kw))) return true;

    if (cleanTarget.includes('gigi') && /cabut|tambal|scaling|karang/.test(nama)) return true;
    if (/kandungan|kia|bidan/.test(cleanTarget) && /kia|hamil|usg|imunisasi|anak|bidan|kandungan/.test(nama)) return true;
    if (cleanTarget.includes('umum') && /umum|konsultasi|periksa/.test(nama)) return true;

    return false;
}

// ==========================================
// 1. WEIGHTED SCORING (100% DATA ASLI DB)
// ==========================================
function hitungWeightedScoring() {
    if (!layananData.length) {
        document.getElementById('wsSummary').innerHTML = 'Belum ada data layanan di database.';
        return;
    }

    const keluhanEl = document.getElementById('wsKeluhan');
    const keluhan = keluhanEl ? keluhanEl.value : '';
    const budget = parseFloat(document.getElementById('wsBudget').value) || 100000;
    const prioritas = document.getElementById('wsPrioritas').value;

    let w1 = 0.50, w2 = 0.30, w3 = 0.20;
    if (prioritas === 'hemat') { w1 = 0.40; w2 = 0.45; w3 = 0.15; }
    if (prioritas === 'cepat') { w1 = 0.45; w2 = 0.15; w3 = 0.40; }

    const hasil = layananData.map(item => {
        const x1 = cocokkanLayanan(item.nama, keluhan) ? 5 : 1;
        const x2 = item.harga <= budget ? 5 : (item.harga <= budget * 1.3 ? 3 : 1);
        const x3 = item.durasi <= 15 ? 5 : (item.durasi <= 20 ? 4 : 3);

        const skor = (w1 * x1) + (w2 * x2) + (w3 * x3);
        const rumusStr = `(${w1.toFixed(2)}×${x1}) + (${w2.toFixed(2)}×${x2}) + (${w3.toFixed(2)}×${x3})`;

        return { ...item, x1, x2, x3, skor, rumusStr };
    }).sort((a, b) => b.skor - a.skor);

    const terbaik = hasil[0];
    document.getElementById('wsSummary').innerHTML = `
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <div class="text-xs font-bold uppercase text-primary">Rekomendasi Terbaik dari Database</div>
                <div class="text-lg font-bold mt-0.5">${terbaik.nama} — Skor Akhir: ${terbaik.skor.toFixed(2)} / 5.00</div>
                <div class="text-xs text-on-surface-variant mt-1">Tarif Database: Rp ${terbaik.harga.toLocaleString('id-ID')} | Estimasi Durasi: ${terbaik.durasi} menit</div>
            </div>
            <a href="${bookingUrl}" class="px-4 py-2 rounded-xl bg-primary text-on-primary text-xs font-bold text-center hover:bg-primary-container transition-all">
                Daftar Layanan Ini
            </a>
        </div>
    `;

    document.getElementById('wsFormulaInfo').innerHTML = `
        <strong>Parameter Bobot Aktif:</strong> Poli Tujuan = "${keluhan}", w₁ (Kecocokan Poli) = ${w1.toFixed(2)}, w₂ (Tarif ≤ Rp ${budget.toLocaleString('id-ID')}) = ${w2.toFixed(2)}, w₃ (Durasi) = ${w3.toFixed(2)}
    `;

    document.getElementById('wsTableBody').innerHTML = hasil.map((row, idx) => `
        <tr class="${idx === 0 ? 'bg-primary/5 font-semibold' : ''}">
            <td class="py-2.5 px-3">${row.nama} ${idx === 0 ? '<span class="ml-1 px-1.5 py-0.5 text-[10px] bg-primary text-white rounded">Terpilih</span>' : ''}</td>
            <td class="py-2.5 px-3">Rp ${row.harga.toLocaleString('id-ID')}</td>
            <td class="py-2.5 px-3">${row.x1}</td>
            <td class="py-2.5 px-3">${row.x2}</td>
            <td class="py-2.5 px-3">${row.x3}</td>
            <td class="py-2.5 px-3 font-mono">${row.rumusStr}</td>
            <td class="py-2.5 px-3 font-bold text-primary">${row.skor.toFixed(2)}</td>
        </tr>
    `).join('');
}

// ==========================================
// 2. LEVENSHTEIN DISTANCE (DATA ASLI DOKTER & LAYANAN)
// ==========================================
function levenshtein(a, b) {
    a = a.toLowerCase().trim();
    b = b.toLowerCase().trim();
    const matrix = Array.from({ length: a.length + 1 }, () => Array(b.length + 1).fill(0));
    for (let i = 0; i <= a.length; i++) matrix[i][0] = i;
    for (let j = 0; j <= b.length; j++) matrix[0][j] = j;

    for (let i = 1; i <= a.length; i++) {
        for (let j = 1; j <= b.length; j++) {
            const cost = a[i - 1] === b[j - 1] ? 0 : 1;
            matrix[i][j] = Math.min(
                matrix[i - 1][j] + 1,
                matrix[i][j - 1] + 1,
                matrix[i - 1][j - 1] + cost
            );
        }
    }
    return matrix[a.length][b.length];
}

function hitungLevenshtein() {
    const input = document.getElementById('levInput').value.trim();
    if (!input || !kamusKlinik.length) return;

    const kandidat = kamusKlinik.map(target => {
        const dist = levenshtein(input, target);
        const maxLen = Math.max(input.length, target.length);
        const similarity = maxLen === 0 ? 100 : ((1 - dist / maxLen) * 100);
        return { target, dist, maxLen, similarity };
    }).sort((a, b) => a.dist - b.dist);

    const best = kandidat[0];
    document.getElementById('levSummary').innerHTML = `
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <div class="text-xs font-bold uppercase text-primary">Saran Koreksi dari Database Klinik</div>
                <div class="text-lg font-bold mt-0.5">Maksud Anda: "${best.target}"?</div>
                <div class="text-xs text-on-surface-variant mt-1">
                    Jarak Edit Terkecil (Distance) = <strong>${best.dist} operasi</strong> | Kemiripan = <strong>${best.similarity.toFixed(1)}%</strong>
                </div>
            </div>
            <a href="${jadwalUrlBase}?q=${encodeURIComponent(best.target)}" class="px-4 py-2 rounded-xl bg-primary text-on-primary text-xs font-bold text-center hover:bg-primary-container transition-all">
                Lihat Jadwal "${best.target}"
            </a>
        </div>
    `;

    document.getElementById('levTableBody').innerHTML = kandidat.slice(0, 10).map((row, idx) => `
        <tr class="${idx === 0 ? 'bg-primary/5 font-semibold' : ''}">
            <td class="py-2.5 px-3 font-mono">"${input}" (${input.length} huruf)</td>
            <td class="py-2.5 px-3">"${row.target}" (${row.target.length} huruf)</td>
            <td class="py-2.5 px-3 font-mono">max(${input.length}, ${row.target.length}) = ${row.maxLen}</td>
            <td class="py-2.5 px-3 font-bold text-primary">${row.dist}</td>
            <td class="py-2.5 px-3 font-mono">(1 - ${row.dist}/${row.maxLen}) × 100% = <strong>${row.similarity.toFixed(1)}%</strong></td>
        </tr>
    `).join('');
}

// ==========================================
// 3. LITTLE'S LAW (DATA LIVE ANTREAN HARI INI)
// ==========================================
function hitungLittlesLaw() {
    const L = Math.max(0, parseFloat(document.getElementById('llAntrean').value) || 0);
    const durasiPerPasien = Math.max(1, parseFloat(document.getElementById('llDurasi').value) || 12);
    const dokter = Math.max(1, parseFloat(document.getElementById('llDokter').value) || 1);

    const lambdaPerDokter = 1 / durasiPerPasien;
    const lambdaTotal = lambdaPerDokter * dokter;
    const waktuTungguMenit = L / lambdaTotal;

    const statusAntrean = L === 0
        ? 'Antrean sedang kosong — pasien dapat langsung dilayani (±0 menit tunggu).'
        : `Perkiraan Waktu Tunggu: ${waktuTungguMenit.toFixed(1)} Menit`;

    document.getElementById('llSummary').innerHTML = `
        <div class="text-xs font-bold uppercase text-primary">Hasil Estimasi Waktu Tunggu Real-Time</div>
        <div class="text-lg font-bold mt-0.5">${statusAntrean}</div>
        <div class="text-xs text-on-surface-variant mt-1">Berdasarkan ${L} antrean aktif dan ${dokter} dokter bertugas dengan rata-rata ${durasiPerPasien} menit/pasien.</div>
    `;

    document.getElementById('llSteps').innerHTML = `
        <div><strong>1. Variabel Input (Real-Time Database):</strong></div>
        <div>   • Jumlah antrean aktif hari ini (L) = <strong>${L} pasien</strong></div>
        <div>   • Rata-rata waktu periksa per pasien (Wₛ) = <strong>${durasiPerPasien} menit/pasien</strong></div>
        <div>   • Jumlah dokter bertugas hari ini (c) = <strong>${dokter} dokter</strong></div>
        <div class="pt-2"><strong>2. Hitung Laju Pelayanan Sistem (λ):</strong></div>
        <div>   • λ = c / Wₛ = ${dokter} / ${durasiPerPasien} = <strong>${lambdaTotal.toFixed(4)} pasien/menit</strong> (${(lambdaTotal * 60).toFixed(1)} pasien/jam)</div>
        <div class="pt-2"><strong>3. Substitusi ke Rumus Hukum Little (W = L / λ):</strong></div>
        <div>   • W = ${L} / ${lambdaTotal.toFixed(4)} = <strong>${waktuTungguMenit.toFixed(1)} menit</strong></div>
    `;
}

// Otomatis jalankan ketiga perhitungan saat halaman selesai dimuat
document.addEventListener('DOMContentLoaded', () => {
    hitungWeightedScoring();
    hitungLevenshtein();
    hitungLittlesLaw();
});
</script>
@endsection