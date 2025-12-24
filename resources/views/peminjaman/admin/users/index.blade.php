<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
@extends('layouts.peminjaman') 

@section('content')
<div class="container">
    <h2 class="my-4">Manajemen Hak Akses User</h2>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>NRP</th>
                <th>Pangkat</th>
                <th>Email</th>
                <th>Status User</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->nrp }}</td>
                    <td>{{ $user->pangkat }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        @if ($user->hasRole('admin-peminjaman'))
                            <span class="badge bg-danger">ADMIN</span>
                        @else
                            <span class="badge bg-secondary">USER BIASA</span>
                        @endif
                    </td>
                    <td>
                        <form action="{{ route('users.toggleAdmin', $user->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-sm 
                                @if ($user->hasRole('admin-peminjaman')) btn-warning @else btn-success @endif">
                                @if ($user->hasRole('admin-peminjaman')) Jadikan User Biasa @else Jadikan Admin @endif
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

</body>
</html>