{{-- Modal Detail & Edit Buku Tamu --}}
<div x-show="openDetail" x-cloak class="fixed inset-0 z-[999] flex items-center justify-center p-4">

    {{-- Backdrop --}}
    <div x-show="openDetail" x-transition.opacity @click="openDetail = false"
        class="absolute inset-0 bg-black/50 backdrop-blur-sm">
    </div>

    {{-- Container Modal --}}
    <div x-show="openDetail" x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-90" @click.outside="openDetail = false"
        class="relative bg-white rounded-2xl shadow-2xl w-full max-w-4xl overflow-hidden max-h-[90vh] overflow-y-auto">

        {{-- Header Modal --}}
        <div class="bg-white px-6 py-4 flex items-center justify-between border-b border-gray-200 sticky top-0 z-10">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-[#173860]/10 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-[#173860]" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>

                <h2 class="text-lg font-bold text-gray-900 leading-tight">
                    Detail & Edit Buku Tamu
                </h2>
            </div>

            <button type="button" @click="openDetail = false" aria-label="Tutup modal"
                class="w-8 h-8 rounded-full bg-red-500 hover:bg-red-600 text-white flex items-center justify-center transition-colors shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        {{-- Form Edit --}}
        <form :action="updateUrl" method="POST">
            @csrf
            @method('PUT')

            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">

                {{-- Kolom Kiri: Data Isian Tamu (Bisa Diedit) --}}
                <div class="space-y-3.5">

                    {{-- Kode Tiket --}}
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">
                            Kode Tiket
                        </label>
                        <p class="bg-gray-50 border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm text-gray-800 font-medium"
                            x-text="selected.kode_tiket">
                        </p>
                    </div>

                    {{-- Jam Mengisi --}}
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">
                            Jam Mengisi Buku Tamu
                        </label>
                        <p class="bg-gray-50 border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm text-gray-800 font-medium"
                            x-text="selected.jam_isi">
                        </p>
                    </div>

                    {{-- Nama Lengkap --}}
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">
                            Nama Lengkap <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="nama_lengkap" x-model="selected.nama_lengkap" required
                            maxlength="100"
                            class="w-full border border-gray-300 rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#173860] focus:border-transparent outline-none transition">
                    </div>

                    {{-- Perusahaan / Instansi --}}
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">
                            Perusahaan / Instansi
                        </label>
                        <input type="text" name="nama_perusahaan" x-model="selected.nama_perusahaan" maxlength="100"
                            class="w-full border border-gray-300 rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#173860] focus:border-transparent outline-none transition">
                    </div>

                    {{-- Email --}}
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">
                            Alamat Email
                        </label>
                        <input type="email" name="email" x-model="selected.email" maxlength="100"
                            class="w-full border border-gray-300 rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#173860] focus:border-transparent outline-none transition">
                    </div>

                    {{-- Nomor Telepon --}}
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">
                            Nomor Telepon
                        </label>
                        <input type="text" name="nomor_telepon" x-model="selected.nomor_telepon" maxlength="20"
                            class="w-full border border-gray-300 rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#173860] focus:border-transparent outline-none transition">
                    </div>

                    {{-- Jenis Permohonan --}}
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">
                            Jenis Permohonan
                        </label>
                        <select name="id_jenis_permohonan" x-model="selected.id_jenis_permohonan"
                            class="w-full border border-gray-300 rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#173860] focus:border-transparent outline-none transition cursor-pointer bg-white">

                            <option value="">- Pilih Jenis Permohonan -</option>

                            @foreach ($jenisPermohonanList as $jp)
                                <option value="{{ $jp->id_jenis_permohonan }}">
                                    {{ $jp->nama_jenis_permohonan }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Sub Bagian --}}
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">
                            Sub Bagian <span class="text-red-500">*</span>
                        </label>
                        <select name="id_sub_bagian" x-model="selected.id_sub_bagian" required
                            class="w-full border border-gray-300 rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#173860] focus:border-transparent outline-none transition cursor-pointer bg-white">

                            <option value="">- Pilih Sub Bagian -</option>

                            @foreach ($subBagianList as $subBagian)
                                <option value="{{ $subBagian->id_sub_bagian }}">
                                    {{ $subBagian->nama_sub_bagian }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Tujuan --}}
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">
                            Tujuan <span class="text-red-500">*</span>
                        </label>
                        <select name="id_tujuan" x-model="selected.id_tujuan" required
                            class="w-full border border-gray-300 rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#173860] focus:border-transparent outline-none transition cursor-pointer bg-white">

                            <option value="">- Pilih Tujuan -</option>

                            @foreach ($tujuanList as $tujuan)
                                <option value="{{ $tujuan->id_tujuan }}">
                                    {{ $tujuan->nama_tujuan }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Permasalahan --}}
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">
                            Permasalahan
                        </label>
                        <textarea name="permasalahan" x-model="selected.permasalahan" rows="3"
                            class="w-full border border-gray-300 rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#173860] focus:border-transparent outline-none transition"></textarea>
                    </div>

                </div>

                {{-- Kolom Kanan: Informasi Penanganan (Read Only) --}}
                <div class="space-y-3.5">

                    {{-- Ditangani Oleh --}}
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">
                            Ditangani Oleh
                        </label>
                        <p class="bg-gray-50 border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm text-gray-800"
                            x-text="selected.pegawai || '-'">
                        </p>
                    </div>

                    {{-- Solusi --}}
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">
                            Solusi
                        </label>
                        <p class="bg-gray-50 border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm text-gray-800 h-32 overflow-y-auto whitespace-pre-line"
                            x-text="selected.solusi || '-'">
                        </p>
                    </div>

                    {{-- Status Tindak Lanjut --}}
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">
                            Status Tindak Lanjut
                        </label>

                        <p class="bg-gray-50 border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm text-gray-800">
                            <span x-show="selected.status_tindak_lanjut === 'belum_eskalasi'">
                                Belum Eskalasi
                            </span>

                            <span x-show="selected.status_tindak_lanjut === 'eskalasi'">
                                Eskalasi
                            </span>

                            <span x-show="selected.status_tindak_lanjut === 'selesai'">
                                Selesai
                            </span>
                        </p>
                    </div>

                </div>
            </div>

            {{-- Footer Modal --}}
            <div class="bg-gray-50 border-t border-gray-200 px-6 py-4 flex justify-end gap-3 sticky bottom-0">

                <button type="button" @click="openDetail = false"
                    class="px-5 py-2.5 rounded-xl border border-gray-300 hover:bg-gray-100 text-gray-700 font-semibold text-sm transition">
                    Tutup
                </button>

                <button type="submit"
                    class="px-6 py-2.5 rounded-xl bg-[#173860] hover:bg-[#102a48] text-white font-semibold text-sm transition flex items-center gap-2 shadow-sm">

                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>

                    Simpan Perubahan
                </button>

            </div>
        </form>
    </div>
</div>
