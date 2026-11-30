@extends('admin.layouts.index')

@section('title', 'Event')

@section('content')
  <div class="row g-4">
    <div class="col-12">
      @include('components.show-errors')

      <div class="card">
        <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-3">
          <h5 class="mb-0">Daftar Event</h5>
          <div class="d-flex flex-wrap align-items-center gap-2">
            <form method="GET" action="{{ route('admin.event.index') }}" class="d-flex gap-2">
              <input type="search" name="search" value="{{ request('search') }}"
                class="form-control" placeholder="Cari event...">
              <button type="submit" class="btn" style="background:#7367f0;color:#fff">Cari</button>
            </form>
            <button type="button" class="btn" style="background:#7367f0;color:#fff"
              data-bs-toggle="modal" data-bs-target="#tambahEventModal">
              <i class="ti ti-plus me-1"></i> Tambah Event
            </button>
          </div>
        </div>

        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-striped align-middle">
              <thead class="table-light">
                <tr>
                  <th>NO.</th>
                  <th>JUDUL</th>
                  <th>SUB JUDUL</th>
                  <th>FOTO</th>
                  <th class="text-center">AKSI</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($event as $item)
                  <tr>
                    <td>{{ $event->firstItem() + $loop->index }}</td>
                    <td>{{ $item->judul }}</td>
                    <td>{{ $item->subjudul }}</td>
                    <td>
                      @if ($item->foto)
                        <img src="{{ asset('storage/'.$item->foto) }}" class="rounded-3"
                          height="96" alt="{{ $item->judul }}" loading="lazy">
                      @else
                        <span class="text-muted">Tidak ada foto</span>
                      @endif
                    </td>
                    <td class="text-center">
                      <button type="button" class="btn btn-sm edit-event-btn"
                        style="background:#7367f0;color:#fff" data-bs-toggle="modal"
                        data-bs-target="#editEventModal" data-id="{{ $item->id }}"
                        data-judul="{{ $item->judul }}" data-subjudul="{{ $item->subjudul }}"
                        data-foto="{{ $item->foto ? asset('storage/'.$item->foto) : '' }}">
                        Edit
                      </button>

                      <form action="{{ route('admin.event.destroy', $item) }}" method="POST"
                        class="d-inline delete-event-form">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                      </form>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="5" class="text-center text-muted py-4">Belum ada event.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>

          @if ($event->hasPages())
            <div class="mt-3">
              {{ $event->links() }}
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="tambahEventModal" tabindex="-1" aria-labelledby="tambahEventModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="tambahEventModalLabel">Tambah Event</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <form action="{{ route('admin.event.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="modal-body">
            <div class="mb-3">
              <label for="judul" class="form-label">Judul</label>
              <input type="text" id="judul" name="judul" value="{{ old('judul') }}"
                class="form-control @error('judul') is-invalid @enderror" required>
              @error('judul')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-3">
              <label for="subjudul" class="form-label">Sub Judul</label>
              <textarea id="subjudul" name="subjudul" class="form-control @error('subjudul') is-invalid @enderror"
                required>{{ old('subjudul') }}</textarea>
              @error('subjudul')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-3">
              <label for="foto" class="form-label">Foto</label>
              <input type="file" id="foto" name="foto"
                class="form-control @error('foto') is-invalid @enderror" accept="image/*" required>
              @error('foto')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn" style="background:#7367f0;color:#fff">Tambahkan</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="modal fade" id="editEventModal" tabindex="-1" aria-labelledby="editEventModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editEventModalLabel">Edit Event</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <form id="editEventForm" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PUT')
          <div class="modal-body">
            <div class="mb-3">
              <label for="edit_judul" class="form-label">Judul</label>
              <input type="text" id="edit_judul" name="judul" class="form-control" required>
            </div>
            <div class="mb-3">
              <label for="edit_subjudul" class="form-label">Sub Judul</label>
              <textarea id="edit_subjudul" name="subjudul" class="form-control" required></textarea>
            </div>
            <div class="mb-3">
              <label for="edit_foto" class="form-label">Foto Baru (opsional)</label>
              <input type="file" id="edit_foto" name="foto" class="form-control" accept="image/*">
              <img id="edit_foto_preview" src="" class="rounded-3 mt-3" style="max-height:150px;max-width:100%" alt="Preview event">
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn" style="background:#7367f0;color:#fff">Simpan</button>
          </div>
        </form>
      </div>
    </div>
  </div>
@endsection

@push('js')
  <script>
    document.querySelectorAll('.edit-event-btn').forEach(function(button) {
      button.addEventListener('click', function() {
        const id = this.dataset.id;
        const photo = this.dataset.foto;

        document.getElementById('editEventForm').action = '{{ route('admin.event.update', ':id') }}'.replace(':id', id);
        document.getElementById('edit_judul').value = this.dataset.judul;
        document.getElementById('edit_subjudul').value = this.dataset.subjudul;

        const preview = document.getElementById('edit_foto_preview');
        if (photo) {
          preview.src = photo;
          preview.hidden = false;
        } else {
          preview.removeAttribute('src');
          preview.hidden = true;
        }
      });
    });

    document.querySelectorAll('.delete-event-form').forEach(function(form) {
      form.addEventListener('submit', function(event) {
        event.preventDefault();

        Swal.fire({
          title: 'Hapus event?',
          text: 'Data event yang dihapus tidak dapat dikembalikan!',
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#d33',
          cancelButtonColor: '#6c757d',
          confirmButtonText: 'Ya, hapus',
          cancelButtonText: 'Batal'
        }).then(function(result) {
          if (result.isConfirmed) {
            form.submit();
          }
        });
      });
    });
  </script>
@endpush
