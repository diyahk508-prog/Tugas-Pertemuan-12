<div class="card shadow-sm mb-3">
    <div class="card-body">

        <div class="form-check mb-2">
            <input class="form-check-input"
                   type="checkbox"
                   name="buku_ids[]"
                   value="{{ $buku->id }}">
        </div>

        <div class="text-center mb-2">
            <h1>📚</h1>
        </div>

        <h5>{{ $buku->judul }}</h5>

        <p>
            <strong>Pengarang:</strong>
            {{ $buku->pengarang }}
        </p>

        <p>
            <strong>Harga:</strong>
            Rp {{ number_format($buku->harga, 0, ',', '.') }}
        </p>

        <p>
            <strong>Stok:</strong>
            {{ $buku->stok }}
        </p>

        <span class="badge bg-primary">
            {{ $buku->kategori }}
        </span>

        @if($buku->stok > 0)
            <span class="badge bg-success">
                Tersedia
            </span>
        @else
            <span class="badge bg-danger">
                Habis
            </span>
        @endif

        @if($showActions)

           <hr>
       
           <div class="btn-group-vertical d-grid gap-2">
       
               <a href="{{ route('buku.show', $buku->id) }}"
                  class="btn btn-info btn-sm text-white">
                   Detail
               </a>
       
               <a href="{{ route('buku.edit', $buku->id) }}"
                  class="btn btn-warning btn-sm">
                   Edit
               </a>

               <form action="{{ route('buku.destroy', $buku->id) }}"
                     method="POST"
                     onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku {{ $buku->judul }}?')">

                   @csrf
                   @method('DELETE')

                   <button type="submit"
                           class="btn btn-danger btn-sm">
                       Hapus
                   </button>

                </form>

          </div>

        @endif       

    </div>
</div>