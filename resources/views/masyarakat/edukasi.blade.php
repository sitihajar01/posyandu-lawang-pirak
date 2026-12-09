@extends('layouts.masyarakat')

@section('title', 'Info & Edukasi Posyandu — Masyarakat')

@section('content')
    <section class="border-b border-emerald-100 pb-4">
        <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Panduan Kesehatan Warga</span>
        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">Info Layanan &amp; Edukasi Posyandu</h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">Ketahui alur pelayanan 5 meja di Posyandu Desa Lawang Pirak dan panduan kesehatan untuk Balita, Ibu Hamil, serta Lansia.</p>
    </section>

    <!-- Alur 5 Meja Posyandu -->
    <section class="bg-white rounded-3xl border border-emerald-100 p-6 shadow-sm space-y-4">
        <h2 class="text-lg font-bold text-slate-900">Alur Pelayanan 5 Meja Posyandu</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 text-xs sm:text-sm">
            <div class="rounded-2xl bg-emerald-50 border border-emerald-100 p-4 space-y-1.5">
                <span class="inline-block px-2.5 py-0.5 rounded-full bg-emerald-600 text-white text-xs font-bold">Meja 1</span>
                <h3 class="font-bold text-slate-900">Pendaftaran</h3>
                <p class="text-slate-600 text-xs">Pendaftaran balita, ibu hamil, dan lansia menggunakan Buku KIA atau NIK oleh Kader.</p>
            </div>
            <div class="rounded-2xl bg-emerald-50 border border-emerald-100 p-4 space-y-1.5">
                <span class="inline-block px-2.5 py-0.5 rounded-full bg-emerald-600 text-white text-xs font-bold">Meja 2</span>
                <h3 class="font-bold text-slate-900">Penimbangan</h3>
                <p class="text-slate-600 text-xs">Pengukuran berat badan, tinggi/panjang badan, lingkar kepala, dan LILA.</p>
            </div>
            <div class="rounded-2xl bg-emerald-50 border border-emerald-100 p-4 space-y-1.5">
                <span class="inline-block px-2.5 py-0.5 rounded-full bg-emerald-600 text-white text-xs font-bold">Meja 3</span>
                <h3 class="font-bold text-slate-900">Pencatatan</h3>
                <p class="text-slate-600 text-xs">Pengisian Buku KIA dan input ke sistem Posyandu agar langsung terbaca oleh warga &amp; Bidan.</p>
            </div>
            <div class="rounded-2xl bg-emerald-50 border border-emerald-100 p-4 space-y-1.5">
                <span class="inline-block px-2.5 py-0.5 rounded-full bg-emerald-600 text-white text-xs font-bold">Meja 4</span>
                <h3 class="font-bold text-slate-900">Penyuluhan &amp; PMT</h3>
                <p class="text-slate-600 text-xs">Konseling gizi seimbang, ASI eksklusif, serta pemberian makanan tambahan (PMT).</p>
            </div>
            <div class="rounded-2xl bg-emerald-50 border border-emerald-100 p-4 space-y-1.5">
                <span class="inline-block px-2.5 py-0.5 rounded-full bg-emerald-600 text-white text-xs font-bold">Meja 5</span>
                <h3 class="font-bold text-slate-900">Pelayanan Medis</h3>
                <p class="text-slate-600 text-xs">Imunisasi, Vitamin A, pemeriksaan ANC/lansia, evaluasi gizi, dan rujukan oleh Bidan.</p>
            </div>
        </div>
    </section>

    <!-- Panduan per Kelompok Sasaran -->
    <section class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl border border-emerald-100 p-6 space-y-3 shadow-sm">
            <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold">Panduan Balita</span>
            <h3 class="text-lg font-bold text-slate-900">Cegah Stunting &amp; Pantau KMS</h3>
            <ul class="space-y-2 text-xs sm:text-sm text-slate-600">
                <li>&bull; <strong>ASI Eksklusif:</strong> Berikan hanya ASI hingga usia 6 bulan.</li>
                <li>&bull; <strong>MP-ASI Bergizi:</strong> Mulai usia 6 bulan lengkapi dengan protein hewani setiap hari.</li>
                <li>&bull; <strong>Vitamin A:</strong> Diberikan rutin setiap Februari &amp; Agustus (biru 6-11 bln, merah 12-59 bln).</li>
                <li>&bull; <strong>Waspada:</strong> Segera konsultasi Bidan jika berat badan anak 2 bulan berturut-turut tidak naik.</li>
            </ul>
        </div>

        <div class="bg-white rounded-2xl border border-blue-100 p-6 space-y-3 shadow-sm">
            <span class="px-2.5 py-1 rounded-full bg-blue-100 text-blue-800 text-xs font-bold">Panduan Ibu Hamil</span>
            <h3 class="text-lg font-bold text-slate-900">Kehamilan Sehat &amp; Aman</h3>
            <ul class="space-y-2 text-xs sm:text-sm text-slate-600">
                <li>&bull; <strong>Pemeriksaan Rutin:</strong> Minimal 6 kali selama kehamilan bersama Bidan/Dokter.</li>
                <li>&bull; <strong>Tablet Tambah Darah:</strong> Minum minimal 90 tablet selama kehamilan untuk cegah anemia.</li>
                <li>&bull; <strong>Pantau LILA:</strong> LILA &lt; 23,5 cm menandakan risiko Kurang Energi Kronis (KEK).</li>
                <li>&bull; <strong>Tanda Bahaya:</strong> Perdarahan, bengkak hebat, atau tekanan darah tinggi harus segera dirujuk.</li>
            </ul>
        </div>

        <div class="bg-white rounded-2xl border border-indigo-100 p-6 space-y-3 shadow-sm">
            <span class="px-2.5 py-1 rounded-full bg-indigo-100 text-indigo-800 text-xs font-bold">Panduan Lansia</span>
            <h3 class="text-lg font-bold text-slate-900">Lansia Aktif &amp; Terkontrol</h3>
            <ul class="space-y-2 text-xs sm:text-sm text-slate-600">
                <li>&bull; <strong>Cek Tekanan Darah:</strong> Waspada jika tekanan darah &ge; 140/90 mmHg.</li>
                <li>&bull; <strong>Cek Gula &amp; Kolesterol:</strong> Periksa berkala di Posyandu Lansia.</li>
                <li>&bull; <strong>Pola Makan:</strong> Kurangi garam, gula, dan lemak jenuh; perbanyak sayur &amp; buah.</li>
                <li>&bull; <strong>Aktivitas Fisik:</strong> Senam lansia atau jalan pagi ringan secara teratur.</li>
            </ul>
        </div>
    </section>
@endsection
