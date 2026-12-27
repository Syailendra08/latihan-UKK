@extends('templates.admin')

@section('content')
    <style>
        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .page-title {
            font-size: 1.55rem;
            font-weight: 700;
            color: #0F172A;
            letter-spacing: -0.02em;
            margin: 0;
        }

        .btn-add-category {
            background-color: #1E40AF;
            color: #FFFFFF;
            border: none;
            border-radius: 999px;
            padding: 10px 20px;
            font-size: 0.88rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            transition: background-color 0.15s ease, transform 0.1s ease;
            box-shadow: 0 6px 16px rgba(30, 64, 175, 0.16);
        }

        .btn-add-category:hover,
        .btn-add-category:focus {
            background-color: #17328A;
            color: #FFFFFF;
        }

        .btn-add-category:active {
            transform: translateY(1px);
        }

        .category-card {
            background-color: #FFFFFF;
            border: 1px solid #E8ECF4;
            border-radius: 16px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }

        .category-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 0;
        }

        .category-table thead th {
            background-color: #EEF2FA;
            color: #64748B;
            font-size: 0.71rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.055em;
            padding: 12px 18px;
            border-bottom: 1px solid #E4E9F2;
            white-space: nowrap;
        }

        .category-table tbody td {
            padding: 14px 18px;
            font-size: 0.86rem;
            color: #475569;
            border-bottom: 1px solid #F0F3F8;
            vertical-align: middle;
        }

        .category-table tbody tr:last-child td {
            border-bottom: none;
        }

        .category-table tbody tr:hover td {
            background-color: #FAFBFD;
        }

        .col-no {
            color: #76767F;
            font-weight: 500;
            width: 62px;
        }

        .category-name {
            font-weight: 700;
            color: #0F172A;
        }

        .category-desc {
            color: #76767F;
        }

        .category-count {
            color: #334155;
            font-weight: 500;
        }

        .action-group {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            justify-content: flex-end;
        }

        .btn-pill-edit {
            background-color: rgba(250, 204, 21, 0.24);
            color: #882D00;
            border: none;
            border-radius: 999px;
            padding: 6px 13px;
            font-size: 0.78rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            text-decoration: none;
            transition: background-color 0.15s ease;
        }

        .btn-pill-edit:hover {
            background-color: rgba(250, 204, 21, 0.42);
            color: #882D00;
        }

        .btn-pill-delete {
            background-color: rgba(136, 45, 0, 0.09);
            color: #882D00;
            border: none;
            border-radius: 999px;
            padding: 6px 13px;
            font-size: 0.78rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            cursor: pointer;
            transition: background-color 0.15s ease;
        }

        .btn-pill-delete:hover {
            background-color: rgba(136, 45, 0, 0.16);
            color: #882D00;
        }

        /* Footer tabel / pagination */
        .table-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            padding: 12px 18px;
            border-top: 1px solid #EEF1F6;
            background-color: #FFFFFF;
            font-size: 0.8rem;
            color: #76767F;
        }

        .pagination-controls {
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .rows-select {
            border: 1px solid #DDE3EE;
            border-radius: 999px;
            padding: 5px 14px;
            font-size: 0.82rem;
            color: #0F172A;
            background-color: #FFFFFF;
            outline: none;
        }

        .page-nav-btn {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background-color: #EEF2FA;
            color: #1E40AF;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.72rem;
            text-decoration: none;
            transition: background-color 0.15s ease;
        }

        .page-nav-btn:hover {
            background-color: rgba(30, 64, 175, 0.16);
            color: #1E40AF;
        }

        .page-indicator {
            font-size: 0.82rem;
            color: #475569;
            font-weight: 500;
        }
    </style>

    <div class="container-fluid py-2 px-0">
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        @if (Session::get('failed'))
            <div class="alert alert-danger">{{ Session::get('failed') }}</div>
        @endif
        <!-- Header halaman -->
        <div class="page-header">
            <h1 class="page-title">Daftar Kategori Terdaftar</h1>
            <a href="{{route('admin.categories.create')}}" class="btn-add-category">
                <i class="fa-solid fa-plus"></i>
                <span>Tambah Kategori</span>
            </a>
        </div>

        <!-- Card Tabel -->
        <div class="category-card">
            <div class="table-responsive">
                <table class="category-table">
                    <thead>
                        <tr>
                            <th class="col-no">No</th>
                            <th>Nama Kategori</th>
                            <th>Deskripsi</th>
                            <th>Jumlah Alat</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $key => $category)
                            <tr>
                                <td class="col-no">
                                    {{ $categories->firstItem() + $key }}
                                </td>
                                <td class="category-name">{{ $category->name }}</td>
                                <td class="category-desc">
                                    {{ $category->description ?? '-' }}
                                </td>
                                <td class="category-count">
                                    {{ $category->tools_count ?? 0 }}
                                </td>
                                <td class="text-end">
                                    <div class="action-group">
                                        <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn-pill-edit">
                                            <i class="fa-solid fa-pen"></i>
                                            <span>Edit</span>
                                        </a>

                                        <form action="{{route('admin.categories.destroy', $category->id)}}" method="POST">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"  class="btn-pill-delete">
                                                 <i class="fa-regular fa-trash-can"></i>
                                                <span>Hapus</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">
                                    Belum ada kategori yang terdaftar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Footer tabel / info jumlah data -->
            <div class="table-footer">
                <span>Menampilkan 1&ndash;6 dari 6 data</span>

                <div class="pagination-controls">
                    <span>Baris</span>
                    <select class="rows-select" aria-label="Jumlah baris">
                        <option selected>6</option>
                        <option>10</option>
                        <option>25</option>
                    </select>
                    <a href="#" class="page-nav-btn" aria-label="Sebelumnya">
                        <i class="fa-solid fa-chevron-left"></i>
                    </a>
                    <span class="page-indicator">1 / 1</span>
                    <a href="#" class="page-nav-btn" aria-label="Berikutnya">
                        <i class="fa-solid fa-chevron-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
