<div class="modal fade" id="daftarAlamat" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel"><b>Daftar Alamat (Sekitar Surabaya)</b></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="/daftar-alamat" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="checkout__input">
                                <p>Nama Penerima<span>*</span></p>
                                <input required type="text" id="nama_penerima" name="nama_penerima">
                            </div>
                        </div>
                    </div>
                    <div class="checkout__input">
                        <p>Alamat <span>*</span></p>
                        <input required type="text" class="checkout__input__add" id="alamat" name="alamat">
                    </div>
                    <div class="checkout__input mb-4">
                        <p>Kecamatan <span>*</span></p>
                        <select name="kecamatan_id" class="form-control" required id="kecamatan_id">
                            <option value="">Pilih Kecamatan</option>
                            @foreach ($kecamatans as $kecamatan)
                                <option value="{{ $kecamatan->id }}">{{ $kecamatan->nama_kecamatan }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="checkout__input">
                                <p>Kode Pos<span>*</span></p>
                                <input required type="number" min="0" id="kode_pos" name="kode_pos">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="checkout__input">
                                <p>No. Handphone<span>*</span></p>
                                <input required type="number" min="0" id="no_hp" name="no_hp">
                            </div>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
