@extends('tamu.layouts.app')

@section('title', 'Form Kunjungan Tamu')

@push('styles')
    <!-- Import Google Font: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body,
        input,
        select,
        textarea,
        button {
            font-family: 'Poppins', sans-serif !important;
        }
    </style>
@endpush

@section('content')
    <main class="container mx-auto mt-6 mb-12 px-4 max-w-4xl">
        <!-- Main Form Card -->
        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">

            <!-- Header Section -->
            <div class="bg-gradient-to-r from-[#173860] to-[#080d1a] px-6 py-10 text-center text-white sm:px-10">
                <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Form Kunjungan Tamu</h2>
                <p class="mt-2 text-sm text-gray-200 max-w-lg mx-auto font-light leading-relaxed">
                    Lengkapi data di bawah ini sesuai identitas Anda. Data akan digunakan untuk keperluan administrasi
                    kunjungan.
                </p>
            </div>

            <div class="p-6 sm:p-10">
                <!-- Alert Error Validation -->
                @if ($errors->any())
                    <div class="mb-6 bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-r-md shadow-sm"
                        role="alert">
                        <p class="font-semibold text-sm mb-1">Mohon periksa kembali isian Anda:</p>
                        <ul class="list-disc list-inside space-y-1 text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Form Start -->
                <form id="formKunjungan" action="{{ route('tamu.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <!-- Form Inputs Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <!-- NIK/NIP (DIHILANGKAN) -->
                        @if (false)
                            <div>
                                <label for="nik_nip" class="block text-sm font-semibold text-gray-700 mb-1">NIK/NIP</label>
                                <input type="text" id="nik_nip" name="nik_nip" value="{{ old('nik_nip') }}"
                                    placeholder="Masukkan NIK atau NIP"
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm transition focus:ring-2 focus:ring-blue-500/20 focus:border-[#173860] outline-none">
                            </div>
                        @endif

                        <!-- Nama Lengkap -->
                        <div>
                            <label for="nama_lengkap" class="block text-sm font-semibold text-gray-700 mb-1">
                                Nama Lengkap <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap') }}"
                                required placeholder="Masukkan nama lengkap Anda"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm transition focus:ring-2 focus:ring-blue-500/20 focus:border-[#173860] outline-none">
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                placeholder="contoh@email.com"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm transition focus:ring-2 focus:ring-blue-500/20 focus:border-[#173860] outline-none">
                        </div>

                        <!-- Nomor Telepon (DIHILANGKAN) -->
                        @if (false)
                            <div>
                                <label for="nomor_telepon" class="block text-sm font-semibold text-gray-700 mb-1">Nomor
                                    Telepon</label>
                                <input type="tel" id="nomor_telepon" name="nomor_telepon"
                                    value="{{ old('nomor_telepon') }}" placeholder="08xxxxxxxxxx"
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm transition focus:ring-2 focus:ring-blue-500/20 focus:border-[#173860] outline-none">
                            </div>
                        @endif

                        <!-- Jenis Permohonan -->
                        <div>
                            <label for="id_jenis_permohonan" class="block text-sm font-semibold text-gray-700 mb-1">Jenis
                                Pemohon</label>
                            <select id="id_jenis_permohonan" name="id_jenis_permohonan"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm transition focus:ring-2 focus:ring-blue-500/20 focus:border-[#173860] outline-none bg-white">
                                <option value="">-- Pilih Jenis Permohonan --</option>
                                @foreach ($jenisPermohonans as $jenis)
                                    <option value="{{ $jenis->id_jenis_permohonan }}" @selected((int) old('id_jenis_permohonan') === $jenis->id_jenis_permohonan)>
                                        {{ $jenis->nama_jenis_permohonan }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Nama Perusahaan -->
                        <div>
                            <label for="nama_perusahaan" class="block text-sm font-semibold text-gray-700 mb-1">Nama
                                Perusahaan / Instansi</label>
                            <input type="text" id="nama_perusahaan" name="nama_perusahaan"
                                value="{{ old('nama_perusahaan') }}" placeholder="Nama instansi atau organisasi"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm transition focus:ring-2 focus:ring-blue-500/20 focus:border-[#173860] outline-none">
                        </div>

                        <!-- Sub Bagian -->
                        <div>
                            <label for="id_sub_bagian" class="block text-sm font-semibold text-gray-700 mb-1">Sub Bagian
                                Tujuan</label>
                            <select id="id_sub_bagian" name="id_sub_bagian"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm transition focus:ring-2 focus:ring-blue-500/20 focus:border-[#173860] outline-none bg-white">
                                <option value="">-- Pilih Sub Bagian --</option>
                                @foreach ($subBagians as $subBagian)
                                    <option value="{{ $subBagian->id_sub_bagian }}" @selected((int) old('id_sub_bagian') === $subBagian->id_sub_bagian)>
                                        {{ $subBagian->nama_sub_bagian }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Tujuan -->
                        <div>
                            <label for="id_tujuan" class="block text-sm font-semibold text-gray-700 mb-1">Tujuan
                                Kunjungan</label>
                            <select id="id_tujuan" name="id_tujuan"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm transition focus:ring-2 focus:ring-blue-500/20 focus:border-[#173860] outline-none bg-white">
                                <option value="">-- Pilih Tujuan --</option>
                                @foreach ($tujuans as $tujuan)
                                    <option value="{{ $tujuan->id_tujuan }}" @selected((int) old('id_tujuan') === $tujuan->id_tujuan)>
                                        {{ $tujuan->nama_tujuan }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Permasalahan (DIHILANGKAN) -->
                        @if (false)
                            <div class="md:col-span-2">
                                <label for="permasalahan"
                                    class="block text-sm font-semibold text-gray-700 mb-1">Permasalahan /
                                    Maksud Kunjungan</label>
                                <textarea id="permasalahan" name="permasalahan" rows="3"
                                    placeholder="Jelaskan secara singkat maksud atau permasalahan kunjungan Anda..."
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm transition focus:ring-2 focus:ring-blue-500/20 focus:border-[#173860] outline-none resize-none">{{ old('permasalahan') }}</textarea>
                            </div>
                        @endif

                        <!-- SECTION VERIFIKASI PARAF & FOTO KAMERA (DIHILANGKAN) -->
                        @if (false)
                            <input type="hidden" name="foto" id="fotoInput">
                        @endif

                    </div>

                    <!-- Action Buttons Section -->
                    <div
                        class="pt-6 border-t border-gray-100 flex flex-col-reverse sm:flex-row items-center justify-end gap-3">
                        <button type="reset" id="resetBtn"
                            class="w-full sm:w-auto px-6 py-2.5 rounded-lg border border-gray-300 text-gray-700 text-sm font-medium hover:bg-gray-50 focus:outline-none transition">
                            Reset Form
                        </button>
                        <button type="submit"
                            class="w-full sm:w-auto px-8 py-2.5 rounded-lg bg-[#173860] hover:bg-[#080d1a] text-white text-sm font-semibold shadow-md hover:shadow-lg transition flex items-center justify-center gap-2 focus:outline-none">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                            Kirim Data Kunjungan
                        </button>
                    </div>
                </form>
                <!-- Form End -->
            </div>
        </div>
    </main>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('formKunjungan');
            const submitBtn = form ? form.querySelector('button[type="submit"]') : null;
            const resetBtn = document.getElementById('resetBtn');

            if (resetBtn && submitBtn) {
                resetBtn.addEventListener('click', function() {
                    submitBtn.disabled = false;
                    submitBtn.classList.remove('opacity-75', 'cursor-not-allowed');
                });
            }

            if (form && submitBtn) {
                form.addEventListener('submit', function(e) {
                    if (submitBtn.disabled) {
                        e.preventDefault();
                        return false;
                    }

                    submitBtn.disabled = true;
                    submitBtn.classList.add('opacity-75', 'cursor-not-allowed');
                    submitBtn.innerHTML = `
                    <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Mengirim Data...
                `;
                });
            }
        });
    </script>
@endpush
