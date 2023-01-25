<div class="modal fade" id="komentarModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Beri Komentar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="/komentar" method="post">
                    @csrf
                    @if ($komentarUser == null)
                        <textarea name="komentar" class="w-100" rows="7" style="resize: none"></textarea>
                    @else
                        <textarea name="komentar" disabled class="w-100" rows="7" style="resize: none">{{ $komentarUser->komentar }}</textarea>
                    @endif

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                @if ($komentarUser == null)
                    <button type="submit" class="btn btn-primary">Simpan Komentar</button>
                @endif
                </form>
            </div>
        </div>
    </div>
</div>
