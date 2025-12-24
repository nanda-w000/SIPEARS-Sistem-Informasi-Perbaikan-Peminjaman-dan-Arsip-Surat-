@extends('layouts.service')
@section('title', 'Daftar Detail Barang')

@section('content')
    <h5 class="card-title">Daftar Barang</h5>

    <form method="GET" action="{{ route('service.public.barang') }}" class="mb-3">
        <div class="input-group">
            <input type="text" name="q" class="form-control" placeholder="Cari berdasarkan nama barang atau nomor registrasi..." value="{{ request('q') }}">
            <button class="btn btn-outline-secondary">Cari</button>
        </div>
    </form>

    <table class="table table-hover">
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama Barang</th>
                <th>Nomor Registrasi</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($services as $service)
                <tr>
                    <td><strong>{{ $services->firstItem() + $loop->index }}</strong></td>
                    <td>{{ $service->item_name }}</td>
                    <td>{{ $service->registration_number }}</td>
                    <td>
                        @if($service->status === 'repairing')
                            <span class="badge bg-warning text-dark">Repairing</span>
                        @else
                            <span class="badge bg-success">Repaired</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('service.public.show', $service) }}" class="btn btn-sm btn-primary">
                            Detail
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Tidak ada data ditemukan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $services->links() }}
@endsection