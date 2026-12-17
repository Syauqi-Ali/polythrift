@extends('layouts.panel')

@section('title', 'Penarikan Dana')

@section('content')
  @include('components.show-errors')

  <h5 class="mb-4">Penarikan Dana</h5>

  <div class="card card-body mb-4" style="border-color: #1c3879; border-radius: 1.25rem;">
    <p class="mb-1">Saldo Tersedia</p>
    <h3 style="color: #1c3879;">Rp{{ number_format($income, 0, ',', '.') }}</h3>
  </div>

  <div class="alert alert-info">
    Pengajuan penarikan dana akan segera tersedia.
  </div>
@endsection