@extends('admin.layouts.index')

@section('title', 'Kategori Produk')

@section('content')
  <div class="card">
    <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-3">
      <h5 class="mb-0">Kategori Produk</h5>

      <div class="d-flex flex-wrap align-items-center gap-2">
        <form method="GET" action="{{ route('admin.product-category.index') }}"
          class="d-flex align-items-center gap-2 flex-nowrap">
          <input type="search" name="search" value="{{ request('search') }}"
            class="form-control" placeholder="Cari kategori..." style="min-width:220px">
          <button type="submit" class="btn flex-shrink-0" style="background:#7367f0;color:#fff">Cari</button>
        </form>
        <button type="button" class="btn" style="background:#7367f0;color:#fff"
          data-bs-toggle="modal" data-bs-target="#tambahCategoryModal">
          <i class="ti ti-plus me-1"></i> Tambah Kategori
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
              <th>NAMA KATEGORI</th>
              <th>GAMBAR KATEGORI</th>
              <th>TYPE</th>
              <th class="text-center">AKSI</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($category as $item)
              <tr>
                <td>{{ $category->firstItem() + $loop->index }}</td>
                <td>{{ $item->title }}</td>
                <td>
                  @if ($item->icon)
                    <img src="{{ asset('storage/'.$item->icon) }}" class="rounded-3"
                      height="96" alt="{{ $item->title }}" loading="lazy">
                  @else
                    <span class="text-muted">-</span>
                  @endif
                </td>
                <td>
                  <span class="badge {{ $item->type === 'atasan' ? 'bg-label-primary' : 'bg-label-info' }}">
                    {{ ucfirst($item->type) }}
                  </span>
                </td>
                <td class="text-center">
                  <button type="button" class="btn btn-sm edit-category-btn"
                    style="background:#7367f0;color:#fff" data-bs-toggle="modal"
                    data-bs-target="#editCategoryModal" data-id="{{ $item->id }}"
                    data-title="{{ $item->title }}" data-type="{{ $item->type }}"
                    data-icon="{{ $item->icon ? asset('storage/'.$item->icon) : '' }}">
                    Edit
                  </button>

                  <form action="{{ route('admin.product-category.destroy', $item) }}" method="POST"
                    class="d-inline delete-category-form">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="5" class="text-center text-muted py-4">Tidak ada kategori ditemukan.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      @if ($category->hasPages())
        <div class="d-flex flex-wrap justify-content-between align-items-center mt-3">
          <small class="text-muted">
            Menampilkan {{ $category->firstItem() }} sampai {{ $category->lastItem() }} dari {{ $category->total() }} hasil
          </small>
          <nav aria-label="Navigasi halaman kategori">
            {{ $category->onEachSide(1)->links('pagination::bootstrap-5') }}
          </nav>
        </div>
      @else
        <div class="mt-3">
          <small class="text-muted">Menampilkan {{ $category->count() }} dari {{ $category->total() }} hasil</small>
        </div>
      @endif
    </div>
  </div>

  <div class="modal fade" id="tambahCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Tambah Kategori</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <form action="{{ route('admin.product-category.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="modal-body">
            <div class="mb-3">
              <label for="title" class="form-label">Nama Kategori</label>
              <input type="text" id="title" name="title" value="{{ old('title') }}"
                class="form-control @error('title') is-invalid @enderror" required>
              @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label for="icon" class="form-label">Icon</label>
              <input type="file" id="icon" name="icon" accept="image/*"
                class="form-control @error('icon') is-invalid @enderror" required>
              @error('icon')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label for="type" class="form-label">Tipe</label>
              <select id="type" name="type" class="form-select @error('type') is-invalid @enderror" required>
                <option value="">Pilih tipe</option>
                <option value="atasan" @selected(old('type') === 'atasan')>Atasan</option>
                <option value="bawahan" @selected(old('type') === 'bawahan')>Bawahan</option>
              </select>
              @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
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

  <div class="modal fade" id="editCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Kategori</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <form id="editCategoryForm" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PUT')
          <div class="modal-body">
            <div class="mb-3">
              <label for="edit_category_title" class="form-label">Nama Kategori</label>
              <input type="text" id="edit_category_title" name="title" class="form-control" required>
            </div>
            <div class="mb-3">
              <label for="edit_category_icon" class="form-label">Icon Baru (opsional)</label>
              <input type="file" id="edit_category_icon" name="icon" accept="image/*" class="form-control">
              <img id="editCategoryIconPreview" src="" class="rounded-3 mt-3"
                style="max-width:100%;max-height:150px" alt="Preview kategori">
            </div>
            <div class="mb-3">
              <label for="edit_category_type" class="form-label">Tipe</label>
              <select id="edit_category_type" name="type" class="form-select" required>
                <option value="atasan">Atasan</option>
                <option value="bawahan">Bawahan</option>
              </select>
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
    document.querySelectorAll('.edit-category-btn').forEach(function(button) {
      button.addEventListener('click', function() {
        const id = this.dataset.id;
        document.getElementById('editCategoryForm').action = '{{ route('admin.product-category.update', ':id') }}'.replace(':id', id);
        document.getElementById('edit_category_title').value = this.dataset.title;
        document.getElementById('edit_category_type').value = this.dataset.type;

        const preview = document.getElementById('editCategoryIconPreview');
        if (this.dataset.icon) {
          preview.src = this.dataset.icon;
          preview.hidden = false;
        } else {
          preview.removeAttribute('src');
          preview.hidden = true;
        }
      });
    });

    document.querySelectorAll('.delete-category-form').forEach(function(form) {
      form.addEventListener('submit', function(event) {
        event.preventDefault();

        Swal.fire({
          title: 'Hapus kategori?',
          text: 'Data kategori yang dihapus tidak dapat dikembalikan!',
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
