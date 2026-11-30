@extends('admin.layouts.index')

@section('title', 'Penarikan Dana')

@section('content')
  <div class="card">
    <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-3">
      <h5 class="mb-0">Daftar Penarikan</h5>

      <form method="GET" action="{{ route('admin.withdraw.index') }}"
        class="d-flex align-items-center gap-2 withdraw-filter">
        <input type="date" name="dateBefore" value="{{ request('dateBefore') }}"
          class="form-control withdraw-date" aria-label="Tanggal awal">
        <input type="date" name="dateAfter" value="{{ request('dateAfter') }}"
          class="form-control withdraw-date" aria-label="Tanggal akhir">
        <input type="search" name="search" value="{{ request('search') }}"
          class="form-control withdraw-search" placeholder="Cari penarikan...">
        @if (request('status'))
          <input type="hidden" name="status" value="{{ request('status') }}">
        @endif
        <div class="withdraw-actions d-flex gap-2 flex-shrink-0">
          @if (request()->hasAny(['dateBefore', 'dateAfter', 'search', 'status']))
            <a href="{{ route('admin.withdraw.index') }}" class="btn btn-light">Reset</a>
          @endif
          <button type="submit" class="btn" style="background:#7367f0;color:#fff">Cari</button>
        </div>
      </form>
    </div>

    <div class="card-body">
      @include('components.show-errors')

      <ul class="nav nav-pills mb-3 flex-wrap">
        @foreach ([
          '' => 'Semua',
          'pending' => 'Menunggu',
          'processed' => 'Diproses',
          'complete' => 'Selesai',
          'failed' => 'Gagal',
        ] as $statusValue => $statusLabel)
          <li class="nav-item">
            <a class="nav-link {{ request('status', '') === $statusValue ? 'active' : '' }}"
              href="{{ route('admin.withdraw.index', array_filter([
                'status' => $statusValue ?: null,
                'search' => request('search'),
                'dateBefore' => request('dateBefore'),
                'dateAfter' => request('dateAfter'),
              ])) }}">{{ $statusLabel }}</a>
          </li>
        @endforeach
      </ul>

      <div class="table-responsive">
        <table class="table table-striped align-middle">
          <thead class="table-light">
            <tr>
              <th>TANGGAL REQUEST</th>
              <th>SELLER</th>
              <th>BANK</th>
              <th>NO. REKENING</th>
              <th>JUMLAH</th>
              <th class="text-center">STATUS</th>
              <th class="text-center">AKSI</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($withdrawals as $item)
              @php
                $status = $item->status instanceof \App\Enums\WithdrawalStatusEnum
                  ? $item->status
                  : \App\Enums\WithdrawalStatusEnum::from($item->status);
              @endphp
              <tr>
                <td>{{ $item->created_at?->translatedFormat('l, d F Y') }}</td>
                <td>
                  <div class="fw-semibold">{{ $item->user?->name ?: '-' }}</div>
                  <small class="text-muted">{{ $item->user?->email }}</small>
                </td>
                <td>{{ $item->bank?->name ?: '-' }}</td>
                <td>{{ $item->bank_number }}</td>
                <td class="fw-semibold">Rp {{ number_format($item->amount ?? 0, 0, ',', '.') }}</td>
                <td class="text-center">
                  <span class="badge text-bg-{{ $status->color() }}">{{ $status->label() }}</span>
                </td>
                <td class="text-center">
                  @if ($status === \App\Enums\WithdrawalStatusEnum::PENDING)
                    <form action="{{ route('admin.withdraw.update', $item) }}" method="POST" class="d-inline">
                      @csrf
                      @method('PUT')
                      <input type="hidden" name="status" value="processed">
                      <button type="submit" class="btn btn-sm btn-warning">Proses</button>
                    </form>
                  @elseif ($status === \App\Enums\WithdrawalStatusEnum::PROCESS)
                    <div class="dropdown d-inline-block">
                      <button type="button" class="btn btn-sm btn-light dropdown-toggle"
                        data-bs-toggle="dropdown" aria-expanded="false">Tindakan</button>
                      <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                          <button type="button" class="dropdown-item text-danger withdraw-failed-btn"
                            data-bs-toggle="modal" data-bs-target="#failedWithdrawModal"
                            data-id="{{ $item->id }}">Gagal</button>
                        </li>
                        <li>
                          <button type="button" class="dropdown-item text-success withdraw-complete-btn"
                            data-bs-toggle="modal" data-bs-target="#completeWithdrawModal"
                            data-id="{{ $item->id }}">Selesaikan</button>
                        </li>
                      </ul>
                    </div>
                  @else
                    <span class="text-muted">-</span>
                  @endif
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="7" class="text-center text-muted py-4">Tidak ada data penarikan.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      @if ($withdrawals->hasPages())
        <div class="d-flex flex-wrap justify-content-between align-items-center mt-3">
          <small class="text-muted">
            Menampilkan {{ $withdrawals->firstItem() }} sampai {{ $withdrawals->lastItem() }} dari {{ $withdrawals->total() }} hasil
          </small>
          <nav aria-label="Navigasi halaman penarikan">
            {{ $withdrawals->onEachSide(1)->links('pagination::bootstrap-5') }}
          </nav>
        </div>
      @else
        <div class="mt-3">
          <small class="text-muted">Menampilkan {{ $withdrawals->count() }} dari {{ $withdrawals->total() }} hasil</small>
        </div>
      @endif
    </div>
  </div>

  <div class="modal fade" id="failedWithdrawModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <form id="failedWithdrawForm" method="POST">
          @csrf
          @method('PUT')
          <input type="hidden" name="status" value="failed">
          <div class="modal-header">
            <h5 class="modal-title">Penarikan Gagal</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
          </div>
          <div class="modal-body">
            <label for="withdraw_failed_message" class="form-label">Alasan</label>
            <textarea id="withdraw_failed_message" name="message" class="form-control"
              placeholder="Masukkan alasan penarikan gagal" required></textarea>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-danger">Simpan</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="modal fade" id="completeWithdrawModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <form id="completeWithdrawForm" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PUT')
          <input type="hidden" name="status" value="complete">
          <div class="modal-header">
            <h5 class="modal-title">Selesaikan Penarikan</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
          </div>
          <div class="modal-body">
            <label for="withdraw_complete_image" class="form-label">Upload Bukti Transfer</label>
            <input type="file" id="withdraw_complete_image" name="image"
              class="form-control" accept="image/*" required>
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
    document.querySelectorAll('.withdraw-failed-btn').forEach(function(button) {
      button.addEventListener('click', function() {
        document.getElementById('failedWithdrawForm').action = '{{ route('admin.withdraw.update', ':id') }}'.replace(':id', this.dataset.id);
      });
    });

    document.querySelectorAll('.withdraw-complete-btn').forEach(function(button) {
      button.addEventListener('click', function() {
        document.getElementById('completeWithdrawForm').action = '{{ route('admin.withdraw.update', ':id') }}'.replace(':id', this.dataset.id);
      });
    });
  </script>
@endpush

@push('style')
  <style>
    .withdraw-filter {
      width: auto;
    }

    .withdraw-filter .withdraw-date {
      width: 150px;
      min-width: 150px;
    }

    .withdraw-filter .withdraw-search {
      width: 220px;
      min-width: 220px;
    }

    @media (max-width: 767.98px) {
      .withdraw-filter {
        width: 100%;
        flex-wrap: wrap;
      }

      .withdraw-filter .withdraw-date,
      .withdraw-filter .withdraw-search {
        width: 100%;
        min-width: 0;
      }

      .withdraw-actions {
        width: 100%;
      }

      .withdraw-actions .btn {
        flex: 1;
      }
    }
  </style>
@endpush
