```blade
@extends('templates.admin')

@section('content')

    @if (Session::get('failed'))
        <div class="alert alert-danger">{{ Session::get('failed') }}</div>
    @endif

    <style>
        .category-form-card {
            background-color: #FFFFFF;
            border: 1px solid #E8ECF4;
            border-radius: 16px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
        }

        .category-form-title {
            color: #0F172A;
            font-size: 1.25rem;
            font-weight: 700;
        }

        .category-form-card .form-label {
            color: #334155;
            font-size: 0.88rem;
            font-weight: 600;
        }

        .category-form-card .form-control {
            border: 1px solid #DDE3EE;
            border-radius: 10px;
            padding: 10px 13px;
            font-size: 0.88rem;
            color: #0F172A;
        }

        .category-form-card .form-control:focus {
            border-color: #1E40AF;
            box-shadow: 0 0 0 3px rgba(30, 64, 175, 0.10);
        }

        .btn-save-category {
            background-color: #1E40AF;
            color: #FFFFFF;
            border: none;
            border-radius: 999px;
            padding: 9px 20px;
            font-size: 0.85rem;
            font-weight: 600;
            transition: background-color 0.15s ease;
        }

        .btn-save-category:hover {
            background-color: #17328A;
            color: #FFFFFF;
        }

        .btn-back-category {
            background-color: #EEF2FA;
            color: #475569;
            border: none;
            border-radius: 999px;
            padding: 9px 20px;
            font-size: 0.85rem;
            font-weight: 600;
            text-decoration: none;
        }

        .btn-back-category:hover {
            background-color: #E2E8F0;
            color: #334155;
        }
    </style>

    <div class="container-fluid py-2 px-0">
        <div class="category-form-card w-100 mx-auto my-3 p-4">

            <h5 class="text-center my-3 category-form-title">
                Tambah Kategori Alat
            </h5>

            <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="name" class="form-label">Nama Kategori</label>
                    <input
                        type="text"
                        class="form-control @error('name') is-invalid @enderror"
                        id="name"
                        name="name"
                        value="{{ $category->name}}"
                        placeholder="Masukkan nama kategori"
                    >

                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Deskripsi</label>
                    <textarea
                        class="form-control @error('description') is-invalid @enderror"
                        id="description"
                        name="description"
                        rows="4"
                        placeholder="Masukkan deskripsi kategori"
                    >{{ $category->description}}</textarea>

                    @error('description')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('admin.categories.index') }}" class="btn-back-category">
                        Kembali
                    </a>

                    <button type="submit" class="btn-save-category">
                        Simpan Kategori
                    </button>
                </div>

            </form>
        </div>
    </div>

@endsection
```
