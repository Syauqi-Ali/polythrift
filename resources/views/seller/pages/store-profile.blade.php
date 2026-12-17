@extends('layouts.panel')

@section('title', 'Profil Lapak')

@section('content')
  @include('components.show-errors')

  <h5 class="mb-4">Profil Lapak</h5>

  <form action="{{ route('seller.profile.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="row gy-4">
      <div class="col-md-7">
        <div class="mb-4">
          <label for="name" class="form-label">Nama Lapak</label>
          <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $store->name) }}">
        </div>
        <div class="mb-4">
          <label for="address" class="form-label">Alamat</label>
          <input type="text" name="address" id="address" class="form-control" value="{{ old('address', $store->address) }}">
        </div>
        <button type="submit" class="shop-btn">Simpan</button>
      </div>
      <div class="col-md-5 text-center">
        <img src="{{ $store->avatar() }}" alt="logo" class="mb-3" style="width: 160px; height: 160px; object-fit: cover; border-radius: 1rem;">
        <input type="file" name="store_logo" accept="image/jpeg,image/png,image/webp" class="form-control">
      </div>
    </div>
  </form>
@endsection