@extends('admin.layouts.index')

@section('title', 'Daftar Pengguna')

@push('style')
  <style>
    .btn {
      background: #7367f0;
      color: #fff;
    }
  </style>
@endpush

@section('content')
  <div class="card">
    <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-3">
      <h5 class="mb-0">Daftar Pengguna</h5>

      <form method="GET" action="{{ route('admin.user.index') }}" class="d-flex align-items-center gap-2 flex-nowrap">
        <input type="hidden" name="role" value="{{ request('role') }}">
        <input type="search" name="search" value="{{ request('search') }}"
          class="form-control" placeholder="Cari pengguna..." style="min-width:220px">
        <button type="submit" class="btn flex-shrink-0" style="background:#7367f0;color:#fff">Cari</button>
      </form>
    </div>

    <div class="card-body">
      @include('components.show-errors')

      <ul class="nav nav-pills mb-3">
        <li class="nav-item">
          <a class="nav-link {{ request('role') ? '' : 'active' }}"
            href="{{ route('admin.user.index', array_filter(['search' => request('search')])) }}">Semua Pengguna</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request('role') === 'user' ? 'active' : '' }}"
            href="{{ route('admin.user.index', ['role' => 'user', 'search' => request('search')]) }}">Pengguna</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request('role') === 'admin' ? 'active' : '' }}"
            href="{{ route('admin.user.index', ['role' => 'admin', 'search' => request('search')]) }}">Admin</a>
        </li>
      </ul>

      <div class="table-responsive">
        <table class="table table-striped align-middle">
          <thead class="table-light">
            <tr>
              <th>NAMA AKUN</th>
              <th>TANGGAL</th>
              <th>PERAN</th>
              <th>STATUS</th>
              <th class="text-center">AKSI</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($users as $item)
              @php
                $role = $item->getUserRoleInstance();
                $status = $item->getUserStatusInstance();
              @endphp
              <tr>
                <td>
                  <div class="fw-semibold">{{ $item->name }}</div>
                  <small class="text-muted">{{ $item->email }}</small>
                </td>
                <td>{{ $item->created_at?->format('d/m/Y') }}</td>
                <td>
                  <span class="badge bg-label-{{ $role->color() }}">{{ $role->label() }}</span>
                </td>
                <td>
                  <span class="badge bg-label-{{ $status['color'] }}">{{ $status['label'] }}</span>
                </td>
                <td class="text-center">
                  <form action="{{ route('admin.user.destroy', $item) }}" method="POST"
                    class="d-inline delete-user-form">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="5" class="text-center text-muted py-4">Tidak ada pengguna ditemukan.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      @if ($users->hasPages())
        <div class="d-flex flex-wrap justify-content-between align-items-center mt-3 user-pagination">
          <small class="text-muted">
            Menampilkan {{ $users->firstItem() }} sampai {{ $users->lastItem() }} dari {{ $users->total() }} hasil
          </small>

          <nav aria-label="Navigasi halaman pengguna">
            {{ $users->onEachSide(1)->links('pagination::bootstrap-5') }}
          </nav>
        </div>
      @else
        <div class="mt-3">
          <small class="text-muted">
            Menampilkan {{ $users->count() }} dari {{ $users->total() }} hasil
          </small>
        </div>
      @endif
    </div>
  </div>
@endsection

@push('js')
  <script>
    document.querySelectorAll('.delete-user-form').forEach(function(form) {
      form.addEventListener('submit', function(event) {
        event.preventDefault();

        Swal.fire({
          title: 'Hapus pengguna?',
          text: 'Data pengguna yang dihapus tidak dapat dikembalikan!',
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
