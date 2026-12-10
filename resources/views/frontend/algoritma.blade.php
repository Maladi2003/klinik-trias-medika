@extends('frontend.layouts.master')

@section('content')
<div class="flex flex-col w-full min-h-screen bg-surface-container-lowest pt-28 pb-16">
    <div class="max-w-5xl mx-auto px-6 w-full space-y-10">

        <!-- Header -->
        <div class="text-center max-w-2xl mx-auto">
            <span class="px-4 py-1.5 rounded-full bg-primary/10 text-primary font-label-md text-label-md uppercase tracking-wider font-bold">
                Penerapan Algoritma Web
            </span>
            <h1 class="text-display-sm md:text-display-md font-display-md text-on-surface mt-3">
                Simulasi & Transparansi Algoritma Klinik
            </h1>
            <p class="text-body-lg text-on-surface-variant mt-2">
                Demonstrasi penerapan 3 algoritma pada sistem Klinik Trias Medika lengkap dengan rincian rumus, variabel input, dan langkah perhitungannya.
            </p>
        </div>

        <!-- ===================================================================== -->
        <!-- 1. ALGORITMA REKOMENDASI: WEIGHTED SCORING + KNOWLEDGE-BASED (1.8 & 3.13) -->
        <!-- ===================================================================== -->
        <section class="bg-surface-container-lowest border border-outline-variant/40 rounded-2xl p-6 md:p-8 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-primary">1. Algoritma Rekomendasi (Knowledge-Based & Weighted Scoring)</span>
                    <h2 class="text-title-lg font-bold text-on-surface mt-1">Rekomendasi Layanan Klinik Berdasarkan Kebutuhan Pasien</h2>
                </div>
                <span class="px-3 py-1 rounded-lg bg-surface-container-low text-xs font-mono text-on-surface-variant">
                    Rumus: Skor = Σ (Bobot × Nilai)
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-5">
                <div>
                    <label class="block text-label-md font-semibold text-on-surface mb-1">Keluhan / Kebutuhan Utama</label>
                    <select id="wsKeluhan" class="w-full h-11 px-3 rounded-xl bg-surface-container-low text-on-surface text-sm">
                        <option value="umum">Demam / Flu / Pemeriksaan Umum</option>
                        <option value="gigi">Sakit Gigi / Cabut / Tambal</option>
                        <option value="kia">Kehamilan / Imunisasi / Anak</option>
                        <option value="lab">Cek Darah / Kolesterol / MCU</option>
                    </select>
                </div>
                <div>
                    <label class="block text-label-md font-semibold text-on-surface mb-1">Anggaran Maksimal (Rp)</label>
                    <input type="number" id="wsBudget" value="150000" step="10000" class="w-full h-11 px-3 rounded-xl bg-surface-container-low text-on-surface text-sm">
                </div>
                <div>
                    <label class="block text-label-md font-semibold text-on-surface mb-1">Prioritas Kriteria</label>
                    <select id="wsPrioritas" class="w-full h-11 px-3 rounded-xl bg-surface-container-low text-on-surface text-sm">
                        <option value="seimbang">Seimbang (Keluhan 50%, Harga 30%, Durasi 20%)</option>
                        <option value="hemat">Hemat Biaya (Keluhan 40%, Harga 45%, Durasi 15%)</option>
                        <option value="cepat">Cepat Selesai (Keluhan 45%, Harga 15%, Durasi 40%)</option>
                    </select>
                </div>
            </div>

            <button type="button" onclick="hitungWeightedScoring()" class="px-6 py-3 rounded-xl bg-primary text-on-primary font-bold text-sm hover:bg-primary-container transition-all cursor-pointer">
                Hitung Rekomendasi & Tampilkan Proses
            </button>

            <!-- Hasil & Proses Hitung -->
            <div id="wsResultBox" class="hidden mt-6 p-5 rounded-xl bg-surface-container-low border border-outline-variant/40 space-y-4">
                <div id="wsSummary" class="p-4 rounded-xl bg-primary/10 border border-primary/20 text-on-surface"></div>
                <div>
                    <h3 class="text-sm font-bold text-on-surface mb-2">Rincian Proses Perhitungan & Perbandingan Kandidat:</h3>
                    <div id="wsFormulaInfo" class="text-xs font-mono bg-surface-container-lowest p-3 rounded-lg border border-outline-variant/30 mb-3 text-on-surface-variant"></div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="border-b border-outline-variant/40 text-on-surface-variant">
                                    <th class="py-2 px-3">Layanan Klinik</th>
                                    <th class="py-2 px-3">Tarif</th>
                                    <th class="py-2 px-3">Skor Keluhan (x₁)</th>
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
        <!-- 2. ALGORITMA JARAK / KEMIRIPAN: LEVENSHTEIN DISTANCE (2.7)            -->
        <!-- ===================================================================== -->
        <section class="bg-surface-container-lowest border border-outline-variant/40 rounded-2xl p-6 md:p-8 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-primary">2. Algoritma Jarak / Kemiripan (Levenshtein Distance)</span>
                    <h2 class="text-title-lg font-bold text-on-surface mt-1">Koreksi Typo Pencarian Dokter & Layanan Klinik</h2>
                </div>
                <span class="px-3 py-1 rounded-lg bg-surface-container-low text-xs font-mono text-on-surface-variant">
                    Operasi: Substitusi, Insersi, Delesi
                </span>
            </div>

            <div class="flex flex-col sm:flex-row gap-3 mb-4">
                <input type="text" id="levInput" value="Poli Gigii" placeholder="Ketik salah eja, misal: Poli Gigii atau Umum" class="flex-1 h-11 px-4 rounded-xl bg-surface-container-low text-on-surface text-sm">
                <button type="button" onclick="hitungLevenshtein()" class="px-6 py-3 rounded-xl bg-primary text-on-primary font-bold text-sm hover:bg-primary-container transition-all cursor-pointer">
                    Cari & Hitung Jarak Edit
                </button>
            </div>

            <div id="levResultBox" class="hidden mt-6 p-5 rounded-xl bg-surface-container-low border border-outline-variant/40 space-y-4">
                <div id="levSummary" class="p-4 rounded-xl bg-primary/10 border border-primary/20 text-on-surface"></div>
                <div>
                    <h3 class="text-sm font-bold text-on-surface mb-2">Tabel Perbandingan Jarak Levenshtein ke Seluruh Data Klinik:</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="border-b border-outline-variant/40 text-on-surface-variant">
                                    <th class="py-2 px-3">Kata Input</th>
                                    <th class="py-2 px-3">Kandidat Target (Database)</th>
                                    <th class="py-2 px-3">Panjang String (m vs n)</th>
                                    <th class="py-2 px-3">Jarak Edit (Distance)</th>
                                    <th class="py-2 px-3">Persentase Kemiripan</th>
                                </tr>
                            </thead>
                            <tbody id="levTableBody" class="divide-y divide-outline-variant/20"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===================================================================== -->
        <!-- 3. ALGORITMA ANTREAN: LITTLE'S LAW / TEORI ANTREAN (3.12)             -->
        <!-- ===================================================================== -->
        <section class="bg-surface-container-lowest border border-outline-variant/40 rounded-2xl p-6 md:p-8 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-primary">3. Algoritma Antrean & Kapasitas (Little's Law)</span>
                    <h2 class="text-title-lg font-bold text-on-surface mt-1">Estimasi Waktu Tunggu Pasien Poli Klinik</h2>
                </div>
                <span class="px-3 py-1 rounded-lg bg-surface-container-low text-xs font-mono text-on-surface-variant">
                    Rumus: W = L / λ
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-5">
                <div>
                    <label class="block text-label-md font-semibold text-on-surface mb-1">Jumlah Pasien di Antrean (L)</label>
                    <input type="number" id="llAntrean" value="5" min="1" max="50" class="w-full h-11 px-3 rounded-xl bg-surface-container-low text-on-surface text-sm">
                </div>
                <div>
                    <label class="block text-label-md font-semibold text-on-surface mb-1">Rata-rata Waktu Periksa / Pasien (Menit)</label>
                    <input type="number" id="llDurasi" value="12" min="3" max="60" class="w-full h-11 px-3 rounded-xl bg-surface-container-low text-on-surface text-sm">
                </div>
                <div>
                    <label class="block text-label-md font-semibold text-on-surface mb-1">Jumlah Dokter Bertugas (c)</label>
                    <input type="number" id="llDokter" value="1" min="1" max="5" class="w-full h-11 px-3 rounded-xl bg-surface-container-low text-on-surface text-sm">
                </div>
            </div>

            <button type="button" onclick="hitungLittlesLaw()" class="px-6 py-3 rounded-xl bg-primary text-on-primary font-bold text-sm hover:bg-primary-container transition-all cursor-pointer">
                Hitung Estimasi Waktu Tunggu
            </button>

            <div id="llResultBox" class="hidden mt-6 p-5 rounded-xl bg-surface-container-low border border-outline-variant/40 space-y-4">
                <div id="llSummary" class="p-4 rounded-xl bg-primary/10 border border-primary/20 text-on-surface"></div>
                <div id="llSteps" class="text-xs font-mono bg-surface-container-lowest p-4 rounded-xl border border-outline-variant/30 space-y-2 text-on-surface"></div>
            </div>
        </section>

    </div>
</div>

@php
    $dbLayanans = $layanans->map(function($item) {
        $nama = strtolower($item->nama_layanan);
        $kat = 'umum';
        if (str_contains($nama, 'gigi')) $kat = 'gigi';
        elseif (str_contains($nama, 'kia') || str_contains($nama, 'anak') || str_contains($nama, 'kandungan')) $kat = 'kia';
        elseif (str_contains($nama, 'lab') || str_contains($nama, 'darah') || str_contains($nama, 'cek')) $kat = 'lab';
        return [
            'nama' => $item->nama_layanan,
            'harga' => (int) ($item->harga ?? 75000),
            'kategori' => $kat,
            'durasi' => $kat === 'gigi' ? 25 : ($kat === 'lab' ? 20 : 15)
        ];
    })->values();

    $dbKamus = $layanans->pluck('nama_layanan')
        ->merge($dokters->pluck('nama_dokter'))
        ->merge($dokters->pluck('spesialisasi'))
        ->filter()
        ->unique()
        ->values();
@endphp

<script>
const layananData = @json($dbLayanans).length > 0 ? @json($dbLayanans) : [
    { nama: 'Poli Umum & Konsultasi', harga: 65000, kategori: 'umum', durasi: 15 },
    { nama: 'Poli Gigi & Perawatan Mulut', harga: 150000, kategori: 'gigi', durasi: 25 },
    { nama: 'Poli KIA & Imunisasi Anak', harga: 85000, kategori: 'kia', durasi: 20 },
    { nama: 'Cek Laboratorium Dasar', harga: 120000, kategori: 'lab', durasi: 15 }
];

const kamusKlinik = @json($dbKamus).length > 0 ? @json($dbKamus) : [
    'Poli Umum', 'Poli Gigi', 'Poli KIA & Kandungan', 'UGD 24 Jam', 'Cek Laboratorium', 'BPJS Kesehatan'
];

// ==========================================
// 1. WEIGHTED SCORING
// ==========================================
function hitungWeightedScoring() {
    const keluhan = document.getElementById('wsKeluhan').value;
    const budget = parseFloat(document.getElementById('wsBudget').value) || 100000;
    const prioritas = document.getElementById('wsPrioritas').value;

    let w1 = 0.50, w2 = 0.30, w3 = 0.20;
    if (prioritas === 'hemat') { w1 = 0.40; w2 = 0.45; w3 = 0.15; }
    if (prioritas === 'cepat') { w1 = 0.45; w2 = 0.15; w3 = 0.40; }

    const hasil = layananData.map(item => {
        const x1 = (item.kategori === keluhan) ? 5 : 1;
        const x2 = item.harga <= budget ? 5 : (item.harga <= budget * 1.3 ? 3 : 1);
        const x3 = item.durasi <= 15 ? 5 : (item.durasi <= 20 ? 4 : 3);

        const skor = (w1 * x1) + (w2 * x2) + (w3 * x3);
        const rumusStr = `(${w1.toFixed(2)}×${x1}) + (${w2.toFixed(2)}×${x2}) + (${w3.toFixed(2)}×${x3})`;

        return { ...item, x1, x2, x3, skor, rumusStr };
    }).sort((a, b) => b.skor - a.skor);

    const terbaik = hasil[0];
    document.getElementById('wsResultBox').classList.remove('hidden');
    document.getElementById('wsSummary').innerHTML = `
        <div class="text-xs font-bold uppercase text-primary">Rekomendasi Terbaik</div>
        <div class="text-lg font-bold mt-0.5">${terbaik.nama} — Skor Akhir: ${terbaik.skor.toFixed(2)} / 5.00</div>
        <div class="text-xs text-on-surface-variant mt-1">Estimasi Tarif: Rp ${terbaik.harga.toLocaleString('id-ID')} | Estimasi Durasi: ${terbaik.durasi} menit</div>
    `;

    document.getElementById('wsFormulaInfo').innerHTML = `
        <strong>Parameter Bobot Aktif:</strong> w₁ (Keluhan) = ${w1.toFixed(2)}, w₂ (Harga ≤ Rp ${budget.toLocaleString('id-ID')}) = ${w2.toFixed(2)}, w₃ (Durasi) = ${w3.toFixed(2)}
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
// 2. LEVENSHTEIN DISTANCE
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
    if (!input) return;

    const kandidat = kamusKlinik.map(target => {
        const dist = levenshtein(input, target);
        const maxLen = Math.max(input.length, target.length);
        const similarity = maxLen === 0 ? 100 : ((1 - dist / maxLen) * 100);
        return { target, dist, maxLen, similarity };
    }).sort((a, b) => a.dist - b.dist);

    const best = kandidat[0];
    document.getElementById('levResultBox').classList.remove('hidden');
    document.getElementById('levSummary').innerHTML = `
        <div class="text-xs font-bold uppercase text-primary">Saran Koreksi Pencarian</div>
        <div class="text-lg font-bold mt-0.5">Maksud Anda: "${best.target}"?</div>
        <div class="text-xs text-on-surface-variant mt-1">
            Jarak Edit Terkecil (Distance) = <strong>${best.dist} operasi</strong> | Tingkat Kemiripan = <strong>${best.similarity.toFixed(1)}%</strong>
        </div>
    `;

    document.getElementById('levTableBody').innerHTML = kandidat.map((row, idx) => `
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
// 3. LITTLE'S LAW (TEORI ANTREAN)
// ==========================================
function hitungLittlesLaw() {
    const L = parseFloat(document.getElementById('llAntrean').value) || 1;
    const durasiPerPasien = parseFloat(document.getElementById('llDurasi').value) || 10;
    const dokter = parseFloat(document.getElementById('llDokter').value) || 1;

    const lambdaPerDokter = 1 / durasiPerPasien;
    const lambdaTotal = lambdaPerDokter * dokter;
    const waktuTungguMenit = L / lambdaTotal;

    document.getElementById('llResultBox').classList.remove('hidden');
    document.getElementById('llSummary').innerHTML = `
        <div class="text-xs font-bold uppercase text-primary">Hasil Estimasi Waktu Tunggu</div>
        <div class="text-lg font-bold mt-0.5">Perkiraan Waktu Tunggu: ${waktuTungguMenit.toFixed(1)} Menit</div>
        <div class="text-xs text-on-surface-variant mt-1">Untuk ${L} pasien dalam antrean dengan ${dokter} dokter bertugas.</div>
    `;

    document.getElementById('llSteps').innerHTML = `
        <div><strong>1. Variabel Input:</strong></div>
        <div>   • Jumlah antrean aktif (L) = <strong>${L} pasien</strong></div>
        <div>   • Rata-rata waktu periksa (Wₛ) = <strong>${durasiPerPasien} menit/pasien</strong></div>
        <div>   • Jumlah dokter aktif (c) = <strong>${dokter} dokter</strong></div>
        <div class="pt-2"><strong>2. Hitung Laju Pelayanan (λ):</strong></div>
        <div>   • λ = c / Wₛ = ${dokter} / ${durasiPerPasien} = <strong>${lambdaTotal.toFixed(4)} pasien/menit</strong> (${(lambdaTotal * 60).toFixed(1)} pasien/jam)</div>
        <div class="pt-2"><strong>3. Substitusi ke Hukum Little (W = L / λ):</strong></div>
        <div>   • W = ${L} / ${lambdaTotal.toFixed(4)} = <strong>${waktuTungguMenit.toFixed(1)} menit</strong></div>
    `;
}
</script>
@endsection