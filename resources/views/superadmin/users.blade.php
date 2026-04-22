@extends('adminlte::page')

@section('title', 'Kelola Role User')

@section('css')
<style>
.sidebar-light-primary .nav-sidebar .nav-link.active {
    background-color: rgba(0, 123, 255, 0.12) !important;
    color: #007bff !important;
    box-shadow: none !important;
}

.sidebar-light-primary .nav-sidebar .nav-item.menu-open > .nav-link {
    background-color: rgba(0, 123, 255, 0.12) !important;
    color: #007bff !important;
    box-shadow: none !important;
}

.sidebar-light-primary .nav-treeview .nav-link.active {
    background-color: rgba(0, 123, 255, 0.08) !important;
    color: #007bff !important;
}

.sidebar-light-primary .nav-sidebar .nav-link:hover,
.sidebar-light-primary .nav-treeview .nav-link:hover {
    background-color: rgba(0, 123, 255, 0.08) !important;
    color: #007bff !important;
}
</style>
@stop

@section('content_header')
    <h1>Kelola Role User</h1>
@stop

@section('content')
<div class="card">

    <div class="card-header">
        <h3 class="card-title">Daftar User</h3>
        <div class="card-tools">
            <span class="badge badge-danger">Super Admin</span>
        </div>
    </div>

    <div class="card-body pb-0">
        <form action="{{ route('superadmin.users') }}" method="GET" class="mb-3">
            <div class="input-group">
                <input type="text" name="search" class="form-control"
                    placeholder="Cari nama atau email..."
                    value="{{ request('search') }}">
                <div class="input-group-append">
                    <button class="btn btn-primary" type="submit">
                        <i class="fas fa-search"></i> Cari
                    </button>
                </div>
            </div>
        </form>

        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle mr-1"></i> {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        @endif
    </div>

    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <thead>
                <tr>
                    <th style="width: 10px">No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Bergabung</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $key => $user)
                <tr>
                    <td>{{ $users->firstItem() + $key }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        @if($user->isSuperAdmin())
                            <span class="badge badge-danger">Super Admin</span>
                        @elseif($user->isAdmin())
                            <span class="badge badge-primary">Admin</span>
                        @else
                            <span class="badge badge-secondary">Customer</span>
                        @endif
                    </td>
                    <td>{{ $user->created_at->format('d M Y') }}</td>
                    <td>
                        @if($user->isSuperAdmin())
                            <span class="text-muted">—</span>
                        @else
                            @if($user->isCustomer())
                            <form action="{{ route('superadmin.promote', $user->id) }}" method="POST" style="display: inline-block;"
                                  onsubmit="return confirm('Promosikan {{ $user->name }} menjadi Admin?')">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-primary btn-sm">
                                    <i class="fas fa-arrow-up"></i> Jadikan Admin
                                </button>
                            </form>
                            @endif

                            @if($user->isAdmin())
                            <form action="{{ route('superadmin.demote', $user->id) }}" method="POST" style="display: inline-block;"
                                  onsubmit="return confirm('Turunkan {{ $user->name }} menjadi Customer?')">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-warning btn-sm">
                                    <i class="fas fa-arrow-down"></i> Jadikan Customer
                                </button>
                            </form>
                            @endif
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">Data tidak ditemukan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($users->hasPages())
    <div class="card-footer clearfix">
        {{ $users->appends(request()->query())->links() }}
    </div>
    @endif

</div>
@stop