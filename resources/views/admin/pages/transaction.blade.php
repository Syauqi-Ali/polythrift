@extends('admin.layouts.index')

@section('title', 'Transaksi')

@push('style')
  <style>
    .transaction-search {
      display: flex;
      align-items: center;
      gap: .5rem;
      flex-wrap: nowrap;
    }

    .transaction-search .form-control {
      min-height: 40px;
    }

    .transaction-search .date-input {
      width: 150px;
    }

    .transaction-search .search-input {
      width: 220px;
    }

    .transaction-status-tabs {
      gap: .35rem;
      padding-bottom: .75rem;
    }

    .transaction-status-tabs .nav-link {
      border-radius: .45rem;
      color: #6d6b77;
      padding: .5rem .75rem;
      white-space: nowrap;
    }

    .transaction-status-tabs .nav-link.active {
      background: #7367f0;
      color: #fff;
      box-shadow: 0 2px 6px rgba(115, 103, 240, .25);
    }

    .transaction-table th {
      white-space: nowrap;
      font-size: .78rem;
      letter-spacing: .02em;
    }

    .transaction-table td {
      vertical-align: middle;
      white-space: nowrap;
    }

    .transaction-table .buyer-cell {
      min-width: 180px;
      white-space: normal;
    }

    .transaction-badge {
      border-radius: 999px;
      padding: .48rem .65rem;
      font-size: .72rem;
      font-weight: 600;
    }

    .detail-transaction-card {
      border: 1px solid #dbdade;
      border-radius: .75rem;
      background: #f8f7fa;
      padding: 1rem;
      height: 100%;
    }

    .detail-transaction-card dt {
      color: #a5a3ae;
      font-size: .78rem;
      font-weight: 600;
    }

    .detail-transaction-card dd {
      color: #4b4b4b;
      font-size: .88rem;
      margin-bottom: .75rem;
    }

    #detailTransactionModal .modal-header {
      border-bottom: 1px solid #dbdade;
    }

    #detailTransactionModal .modal-footer {
      border-top: 0;
    }

    @media (max-width: 767.98px) {
      .transaction-search {
        width: 100%;
        flex-wrap: wrap;
      }

      .transaction-search .date-input,
      .transaction-search .search-input {
        width: 100%;
      }

      .transaction-status-tabs {
        overflow-x: auto;
        flex-wrap: nowrap;
      }
    }
  </style>
@endpush

@section('content')
  <div class="card">
    <div class="card-header">
      <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
        <h5 class="mb-0">Daftar Transaksi</h5>

        <form method="GET" action="{{ route('admin.transaction.index') }}"
          class="transaction-search">
          <input type="date" name="dateBefore" value="{{ request('dateBefore') }}"
            class="form-control date-input" aria-label="Tanggal awal">
          <input type="date" name="dateAfter" value="{{ request('dateAfter') }}"
            class="form-control date-input" aria-label="Tanggal akhir">
          <input type="search" name="search" value="{{ request('search') }}"
            class="form-control search-input" placeholder="Cari transaksi...">
          @if (request('status'))
            <input type="hidden" name="status" value="{{ request('status') }}">
          @endif
          <button type="submit" class="btn flex-shrink-0" style="background:#7367f0;color:#fff">Cari</button>
        </form>
      </div>
    </div>

    <div class="card-body">
      @include('components.show-errors')

      <ul class="nav nav-pills mb-3 flex-wrap transaction-status-tabs">
        @php
          $statusFilters = [
            '' => 'Semua',
            'UNPAID' => 'Belum Bayar',
            'PAID' => 'Sudah Bayar',
            'REFUND' => 'Dikembalikan',
            'EXPIRED' => 'Kedaluwarsa',
            'FAILED' => 'Gagal',
          ];
        @endphp
        @foreach ($statusFilters as $statusValue => $statusLabel)
          <li class="nav-item">
            <a class="nav-link {{ request('status', '') === $statusValue ? 'active' : '' }}"
              href="{{ route('admin.transaction.index', array_filter([
                'status' => $statusValue ?: null,
                'search' => request('search'),
                'dateBefore' => request('dateBefore'),
                'dateAfter' => request('dateAfter'),
              ])) }}">{{ $statusLabel }}</a>
          </li>
        @endforeach
      </ul>

      <div class="table-responsive">
        <table class="table table-striped align-middle transaction-table">
          <thead class="table-light">
            <tr>
              <th>NO.</th>
              <th>PEMBELI</th>
              <th>TOKO</th>
              <th>HARGA</th>
              <th>TANGGAL</th>
              <th class="text-center">STATUS PENGIRIMAN</th>
              <th class="text-center">STATUS PEMBAYARAN</th>
              <th class="text-center">DETAIL</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($transactions as $item)
              @php
                $deliveryLabels = [
                  'selesaikan pesanan' => ['Selesaikan Pesanan', 'danger'],
                  'dikemas' => ['Dikemas', 'warning'],
                  'diantar' => ['Diantar', 'warning'],
                  'diterima' => ['Diterima', 'warning'],
                  'selesai' => ['Selesai', 'success'],
                ];
                [$deliveryLabel, $deliveryColor] = $deliveryLabels[$item->delivery_status] ?? [$item->delivery_status, 'secondary'];

                $statusLabels = [
                  'UNPAID' => ['Belum Bayar', 'danger'],
                  'PAID' => ['Sudah Bayar', 'success'],
                  'EXPIRED' => ['Pembayaran Kedaluwarsa', 'danger'],
                  'REFUND' => ['Produk Dikembalikan', 'warning'],
                  'FAILED' => ['Pembayaran Gagal', 'danger'],
                ];
                [$statusLabel, $statusColor] = $statusLabels[$item->status] ?? [$item->status, 'secondary'];
                $storeNames = $item->order
                  ->map(fn ($order) => $order->product?->userstore?->name)
                  ->filter()
                  ->unique()
                  ->join(', ');
              @endphp
              <tr>
                <td>{{ $transactions->firstItem() + $loop->index }}</td>
                <td class="buyer-cell">
                  <div class="fw-semibold">{{ $item->user?->name ?: '-' }}</div>
                  <small class="text-muted">{{ $item->user?->email }}</small>
                </td>
                <td>{{ $storeNames ?: '-' }}</td>
                <td>Rp {{ number_format($item->total ?? 0, 0, ',', '.') }}</td>
                <td>{{ $item->created_at?->translatedFormat('d F Y') }}</td>
                <td class="text-center">
                  <span class="badge text-bg-{{ $deliveryColor }} transaction-badge">{{ $deliveryLabel }}</span>
                </td>
                <td class="text-center">
                  <span class="badge text-bg-{{ $statusColor }} transaction-badge">{{ $statusLabel }}</span>
                </td>
                <td class="text-center">
                  <button type="button" class="btn btn-sm transaction-detail-btn"
                    style="background:#7367f0;color:#fff" data-bs-toggle="modal"
                    data-bs-target="#detailTransactionModal"
                    data-buyer="{{ $item->user?->name ?: '-' }}"
                    data-store="{{ $storeNames ?: '-' }}"
                    data-date="{{ $item->created_at?->translatedFormat('d F Y') }}"
                    data-reference="{{ $item->reference_id }}"
                    data-payment="{{ $item->payment_method }}"
                    data-admin="Rp {{ number_format((int) $item->biaya_admin, 0, ',', '.') }}"
                    data-product-total="Rp {{ number_format((int) $item->total_harga, 0, ',', '.') }}"
                    data-delivery="{{ $deliveryLabel }}"
                    data-status="{{ $statusLabel }}"
                    data-total="Rp {{ number_format($item->total ?? 0, 0, ',', '.') }}">
                    <i class="ti ti-eye"></i>
                  </button>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="8" class="text-center text-muted py-4">Tidak ada transaksi ditemukan.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      @if ($transactions->hasPages())
        <div class="d-flex flex-wrap justify-content-between align-items-center mt-3">
          <small class="text-muted">
            Menampilkan {{ $transactions->firstItem() }} sampai {{ $transactions->lastItem() }} dari {{ $transactions->total() }} hasil
          </small>
          <nav aria-label="Navigasi halaman transaksi">
            {{ $transactions->onEachSide(1)->links('pagination::bootstrap-5') }}
          </nav>
        </div>
      @else
        <div class="mt-3">
          <small class="text-muted">Menampilkan {{ $transactions->count() }} dari {{ $transactions->total() }} hasil</small>
        </div>
      @endif
    </div>
  </div>

  <div class="modal fade" id="detailTransactionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Detail Transaksi</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-6">
              <div class="detail-transaction-card">
                <h6 class="fw-semibold mb-3">Informasi Transaksi</h6>
                <dl class="row mb-0">
                  <dt class="col-sm-5">Pembeli</dt><dd class="col-sm-7" id="detailTransactionBuyer"></dd>
                  <dt class="col-sm-5">Toko</dt><dd class="col-sm-7" id="detailTransactionStore"></dd>
                  <dt class="col-sm-5">Tanggal</dt><dd class="col-sm-7" id="detailTransactionDate"></dd>
                  <dt class="col-sm-5">No Reference</dt><dd class="col-sm-7" id="detailTransactionReference"></dd>
                </dl>
              </div>
            </div>
            <div class="col-md-6">
              <div class="detail-transaction-card">
                <h6 class="fw-semibold mb-3">Rincian Pembayaran</h6>
                <dl class="row mb-0">
                  <dt class="col-sm-6">Pembayaran</dt><dd class="col-sm-6" id="detailTransactionPayment"></dd>
                  <dt class="col-sm-6">Biaya Admin</dt><dd class="col-sm-6" id="detailTransactionAdmin"></dd>
                  <dt class="col-sm-6">Total Produk</dt><dd class="col-sm-6" id="detailTransactionProductTotal"></dd>
                  <dt class="col-sm-6">Total Transaksi</dt><dd class="col-sm-6 text-primary fw-bold" id="detailTransactionTotal"></dd>
                  <dt class="col-sm-6">Status Pengiriman</dt><dd class="col-sm-6" id="detailTransactionDelivery"></dd>
                  <dt class="col-sm-6">Status Pembayaran</dt><dd class="col-sm-6" id="detailTransactionStatus"></dd>
                </dl>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@push('js')
  <script>
    document.querySelectorAll('.transaction-detail-btn').forEach(function(button) {
      button.addEventListener('click', function() {
        document.getElementById('detailTransactionBuyer').textContent = this.dataset.buyer;
        document.getElementById('detailTransactionStore').textContent = this.dataset.store;
        document.getElementById('detailTransactionDate').textContent = this.dataset.date;
        document.getElementById('detailTransactionReference').textContent = this.dataset.reference;
        document.getElementById('detailTransactionPayment').textContent = this.dataset.payment;
        document.getElementById('detailTransactionAdmin').textContent = this.dataset.admin;
        document.getElementById('detailTransactionProductTotal').textContent = this.dataset.productTotal;
        document.getElementById('detailTransactionTotal').textContent = this.dataset.total;
        document.getElementById('detailTransactionDelivery').textContent = this.dataset.delivery;
        document.getElementById('detailTransactionStatus').textContent = this.dataset.status;
      });
    });
  </script>
@endpush
