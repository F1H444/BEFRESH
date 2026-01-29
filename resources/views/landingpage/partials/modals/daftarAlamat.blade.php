<div class="modal fade" id="daftarAlamat" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content !rounded-[3rem] border-none shadow-2xl overflow-hidden">
            <div class="modal-header !p-10 !border-b-0 bg-secondary/30 relative">
                <div class="absolute top-0 right-0 w-32 h-32 bg-primary/5 rounded-full -mr-16 -mt-16"></div>
                <h5 class="modal-title font-black text-2xl text-dark uppercase tracking-tight relative z-10"
                    id="exampleModalLabel">
                    <span class="text-primary italic">Tambah</span> Alamat Baru
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="/daftar-alamat" method="POST">
                @csrf
                <div class="modal-body !p-10 space-y-6">
                    <div class="space-y-2">
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-[2px]">Nama
                            Penerima</label>
                        <input required type="text" name="nama_penerima" placeholder="Contoh: Budi Santoso"
                            class="w-full p-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-4 focus:ring-primary/10 focus:border-primary transition-all font-bold outline-none">
                    </div>

                    <div class="space-y-2">
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-[2px]">Alamat
                            Lengkap</label>
                        <input required type="text" name="alamat" placeholder="Nama jalan, nomor rumah, RT/RW..."
                            class="w-full p-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-4 focus:ring-primary/10 focus:border-primary transition-all font-bold outline-none">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-[2px]">Kecamatan
                                (Surabaya)</label>
                            <select name="kecamatan_id" required id="kecamatan_id"
                                class="w-full p-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-4 focus:ring-primary/10 focus:border-primary transition-all font-bold outline-none appearance-none cursor-pointer">
                                <option value="">Pilih Kecamatan</option>
                                @foreach ($kecamatans as $kecamatan)
                                    <option value="{{ $kecamatan->id }}">{{ $kecamatan->nama_kecamatan }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="space-y-2">
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-[2px]">Kode
                                Pos</label>
                            <input required type="number" name="kode_pos" placeholder="60XXX"
                                class="w-full p-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-4 focus:ring-primary/10 focus:border-primary transition-all font-bold outline-none">
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-[2px]">Nomor
                            Handphone</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 font-bold text-gray-400">+62</span>
                            <input required type="number" name="no_hp" placeholder="8123456789"
                                class="w-full pl-14 pr-4 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-4 focus:ring-primary/10 focus:border-primary transition-all font-bold outline-none">
                        </div>
                    </div>
                </div>
                <div class="modal-footer !p-10 !border-t-0 flex gap-4">
                    <button type="button"
                        class="flex-1 py-4 px-6 rounded-2xl font-black uppercase tracking-widest text-[10px] bg-gray-100 text-gray-500 hover:bg-gray-200 transition-all"
                        data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-primary-modern flex-1 !justify-center gap-2">Simpan Alamat <i
                            data-lucide="save" class="w-4 h-4"></i></button>
                </div>
            </form>
        </div>
    </div>
</div>
