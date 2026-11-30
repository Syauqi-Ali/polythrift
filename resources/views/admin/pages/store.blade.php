@extends('admin.layouts.index')

@section('title', 'Daftar Toko')

@push('style')
  <style>
    .btn {
      color: #fff;
    }
  </style>
@endpush

@section('content')
  <div class="card">
    <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-3">
      <h5 class="mb-0">Daftar Toko</h5>

      <form method="GET" action="{{ route('admin.store.index') }}"
        class="d-flex align-items-center gap-2 flex-nowrap">
        <input type="search" name="search" value="{{ request('search') }}"
          class="form-control" placeholder="Cari toko..." style="min-width:220px">
        <button type="submit" class="btn flex-shrink-0" style="background:#7367f0;color:#fff">Cari</button>
      </form>
    </div>

    <div class="card-body">
      @include('components.show-errors')

      <div class="table-responsive">
        <table class="table table-striped align-middle">
          <thead class="table-light">
            <tr>
              <th>NAMA TOKO</th>
              <th>ALAMAT</th>
              <th>TANGGAL</th>
              <th>NO TELP</th>
              <th class="text-center">STATUS</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($stores as $item)
              <tr>
                <td>
                  <div class="fw-semibold">{{ $item->name }}</div>
                  @if ($item->username)
                    <small class="text-muted">{{ '@'.$item->username }}</small>
                  @endif
                </td>
                <td>{{ $item->address ?: '-' }}</td>
                <td>{{ $item->created_at?->format('d/m/Y') }}</td>
                <td>{{ $item->user?->phone ?: '-' }}</td>
                <td class="text-center">
                  <div class="d-flex justify-content-center align-items-center gap-2">
                    @if ($item->user?->banned)
                      <span class="badge bg-danger">Tidak Aktif</span>
                    @else
                      <span class="badge bg-success">Aktif</span>
                    @endif

                    <div class="dropdown">
                      <button type="button" class="btn btn-sm btn-light dropdown-toggle"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        Ubah
                      </button>
                      <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                          <form action="{{ route('admin.store.update', $item) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="status" value="0">
                            <button type="submit" class="dropdown-item text-success">Aktif</button>
                          </form>
                        </li>
                        <li>
                          <form action="{{ route('admin.store.update', $item) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="status" value="1">
                            <button type="submit" class="dropdown-item text-danger">Tidak Aktif</button>
                          </form>
                        </li>
                      </ul>
                    </div>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="5" class="text-center text-muted py-4">Tidak ada toko ditemukan.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      @if ($stores->hasPages())
        <div class="d-flex flex-wrap justify-content-between align-items-center mt-3">
          <small class="text-muted">
            Menampilkan {{ $stores->firstItem() }} sampai {{ $stores->lastItem() }} dari {{ $stores->total() }} hasil
          </small>
          <nav aria-label="Navigasi halaman toko">
            {{ $stores->onEachSide(1)->links('pagination::bootstrap-5') }}
          </nav>
        </div>
      @else
        <div class="mt-3">
          <small class="text-muted">
            Menampilkan {{ $stores->count() }} dari {{ $stores->total() }} hasil
          </small>
        </div>
      @endif
    </div>
  </div>
@endsection
