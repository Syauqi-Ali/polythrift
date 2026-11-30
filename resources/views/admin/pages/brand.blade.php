@extends('admin.layouts.index')

@section('title', 'Merk')

@section('content')
  <div class="card">
    <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-3">
      <h5 class="mb-0">Daftar Brand</h5>

      <div class="d-flex flex-wrap align-items-center gap-2">
        <form method="GET" action="{{ route('admin.brand.index') }}"
          class="d-flex align-items-center gap-2 flex-nowrap">
          <input type="search" name="search" value="{{ request('search') }}"
            class="form-control" placeholder="Cari brand..." style="min-width:220px">
          <button type="submit" class="btn flex-shrink-0" style="background:#7367f0;color:#fff">Cari</button>
        </form>
        <button type="button" class="btn" style="background:#7367f0;color:#fff"
          data-bs-toggle="modal" data-bs-target="#tambahBrandModal">
          <i class="ti ti-plus me-1"></i> Tambah Brand
        </button>
      </div>
    </div>

    <div class="card-body">
      @include('components.show-errors')

      <div class="table-responsive">
        <table class="table table-striped align-middle">
          <thead class="table-light">
            <tr>
              <th>NO.</th>
              <th>NAMA BRAND</th>
              <th>LOGO</th>
              <th class="text-center">AKSI</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($brands as $item)
              <tr>
                <td>{{ $brands->firstItem() + $loop->index }}</td>
                <td>{{ $item->title }}</td>
                <td>
                  @if ($item->logo)
                    <img src="{{ asset('storage/'.$item->logo) }}" class="rounded-3"
                      height="96" alt="{{ $item->title }}" loading="lazy">
                  @else
                    <span class="text-muted">-</span>
                  @endif
                </td>
                <td class="text-center">
                  <button type="button" class="btn btn-sm edit-brand-btn"
                    style="background:#7367f0;color:#fff" data-bs-toggle="modal"
                    data-bs-target="#editBrandModal" data-id="{{ $item->id }}"
                    data-title="{{ $item->title }}"
                    data-logo="{{ $item->logo ? asset('storage/'.$item->logo) : '' }}">
                    Edit
                  </button>

                  <form action="{{ route('admin.brand.destroy', $item) }}" method="POST"
                    class="d-inline delete-brand-form">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="4" class="text-center text-muted py-4">Tidak ada brand ditemukan.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      @if ($brands->hasPages())
        <div class="d-flex flex-wrap justify-content-between align-items-center mt-3">
          <small class="text-muted">
            Menampilkan {{ $brands->firstItem() }} sampai {{ $brands->lastItem() }} dari {{ $brands->total() }} hasil
          </small>
          <nav aria-label="Navigasi halaman brand">
            {{ $brands->onEachSide(1)->links('pagination::bootstrap-5') }}
          </nav>
        </div>
      @else
        <div class="mt-3">
          <small class="text-muted">Menampilkan {{ $brands->count() }} dari {{ $brands->total() }} hasil</small>
        </div>
      @endif
    </div>
  </div>

  <div class="modal fade" id="tambahBrandModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Tambah Brand</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <form action="{{ route('admin.brand.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="modal-body">
            <div class="mb-3">
              <label for="title" class="form-label">Nama Brand</label>
              <input type="text" id="title" name="title" value="{{ old('title') }}"
                class="form-control @error('title') is-invalid @enderror" required>
              @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label for="logo" class="form-label">Logo</label>
              <input type="file" id="logo" name="logo" accept="image/*"
                class="form-control @error('logo') is-invalid @enderror" required>
              @error('logo')<div class="invalid-feedback">{{ $message }}</div>@enderror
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

  <div class="modal fade" id="editBrandModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Brand</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <form id="editBrandForm" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PUT')
          <div class="modal-body">
            <div class="mb-3">
              <label for="edit_brand_title" class="form-label">Nama Brand</label>
              <input type="text" id="edit_brand_title" name="title" class="form-control" required>
            </div>
            <div class="mb-3">
              <label for="edit_brand_logo" class="form-label">Logo Baru (opsional)</label>
              <input type="file" id="edit_brand_logo" name="logo" accept="image/*" class="form-control">
              <img id="editBrandLogoPreview" src="" class="rounded-3 mt-3"
                style="max-width:100%;max-height:150px" alt="Preview brand">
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
    document.querySelectorAll('.edit-brand-btn').forEach(function(button) {
      button.addEventListener('click', function() {
        document.getElementById('editBrandForm').action = '{{ route('admin.brand.update', ':id') }}'.replace(':id', this.dataset.id);
        document.getElementById('edit_brand_title').value = this.dataset.title;

        const preview = document.getElementById('editBrandLogoPreview');
        if (this.dataset.logo) {
          preview.src = this.dataset.logo;
          preview.hidden = false;
        } else {
          preview.removeAttribute('src');
          preview.hidden = true;
        }
      });
    });

    document.querySelectorAll('.delete-brand-form').forEach(function(form) {
      form.addEventListener('submit', function(event) {
        event.preventDefault();

        Swal.fire({
          title: 'Hapus brand?',
          text: 'Data brand yang dihapus tidak dapat dikembalikan!',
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
