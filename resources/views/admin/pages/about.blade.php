@extends('admin.layouts.index')

@section('title', 'Data Tentang Kami')

@section('link')
    <link href="{{ asset('additional-assets/summernote-0.8.20/summernote-lite.min.css') }}" rel="stylesheet" />
@endsection

@push('style')
    <style>
        .description {
            display: block;
            max-width: 30rem;
            break-word;
            overflow-wrap: break-word;
            white-space: normal;
        }

        .btn {
            background: #7367f0;
            color: #fff;
        }
    </style>
    <style>
    .container, .container-fluid, .container-sm, .container-md, .container-lg, .container-xl, .container-xxl {
        padding-right: 3rem;
        padding-left: 3rem;
        margin-bottom: 2rem;
    }

  .image-preview-container {
    position: relative;
    width: 325px;
    height: 310px;
    border-radius: 15px;
    overflow: hidden;
    border: 2px solid #ddd;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
}

.image-preview-container img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.pencil-icon {
    position: absolute;
    bottom: 10px;
    right: 10px;
    background-color: white;
    border-radius: 50%;
    padding: 10px;
    cursor: pointer;
    border: 2px solid #ddd;
    display: flex;
    align-items: center;
    justify-content: center;
}

.pencil-icon i {
    font-size: 16px;
    color: #000;
}

.upload-input input[type="file"] {
    display: none;
}

textarea.form-control {
    min-height: calc(10em + 0.844rem + calc(var(--bs-border-width)* 2));
}
    </style>
@endpush

@section('content')
    <section class="about card" id="basics" style="display: none;">
        <div class="container">
        </div>
    </section>
    {{-- @foreach ($aboutUs as $about) --}}
    <div class="card" id="notbasics">
        <div class="container">

            <form action="{{ route('admin.about.update', $aboutUs->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="img-upload-section">
                    <div class="logo-wrapper">
                        <div class="logo-upload mt-5 mb-5">
                            <div class="image-preview-container" id="avatar-preview-container">
                                <img src="{{ asset("storage/$aboutUs->image") }}"
                                    alt="up" class="upload-img" id="upload-img" style="object-fit: cover;">
                                <label for="input-file" class="pencil-icon">
                                    <i class="fas fa-pencil-alt"></i>
                                </label>
                                <input type="file" name="image" accept="image/jpeg, image/jpg, image/png, image/webp"
                                    id="input-file" onchange="previewImage(event, 'upload-img')" style="display: none;">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="title" class="form-label">Judul</label>
                    <input type="text" class="form-control @error('title') is-invalid @enderror"
                        id="title" name="title" value="{{ $aboutUs->title }}">

                    @error('title')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>


                <div class="mb-3">
                    <label for="description" class="form-label">Deskripsi</label>
                    <textarea class="form-control @error('description') is-invalid @enderror" name="description"
                        aria-label="With textarea">{{ $aboutUs->description }}</textarea>
                    @error('description')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                <div class="pt-2 d-flex gap-3 justify-content-end">
                    <button type="submit" class="btn btn" style="background: #7367f0">Simpan</button>
                </div>
            </form>
        </div>
    </div>
    {{-- @endforeach --}}
@endsection

@push('js')
    <script type="text/javascript">
    </script>
    <script>
        function previewImage(event, previewId) {
            const input = event.target;
            const reader = new FileReader();

            reader.onload = function() {
                const previewImage = document.getElementById(previewId);
                previewImage.src = reader.result;
                previewImage.style.display = 'block';
            }

            if (input.files && input.files[0]) {
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
@endpush
