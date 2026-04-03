@extends('layouts.app')

@section('content')

<div class="container mt-5">

    <div class="card shadow-lg">

        <!-- HEADER -->
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">👑 Management User</h4>

            <a href="/users/create" class="btn btn-success btn-sm">
                + Tambah User
            </a>
        </div>

        <!-- BODY -->
        <div class="card-body">

            <table class="table table-hover table-bordered text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($users as $index => $user)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>

                        <!-- ROLE BADGE -->
                        <td>
                            @if($user->role === 'super_admin')
                                <span class="badge bg-warning text-dark">👑 Super Admin</span>

                            @elseif($user->role === 'admin')
                                <span class="badge bg-danger">🛠️ Admin</span>

                            @else
                                <span class="badge bg-primary">👤 User</span>
                            @endif
                        </td>

                        <!-- AKSI -->
                        <td>

                            {{-- 👑 SUPER ADMIN (FULL AKSES) --}}
                            @if(auth()->user()->role === 'super_admin')

                                <a href="/users/edit/{{ $user->id }}" class="btn btn-warning btn-sm">Edit</a>

                                <form action="/users/delete/{{ $user->id }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin hapus user ini?')">
                                        Hapus
                                    </button>
                                </form>

                            {{-- 🛠️ ADMIN --}}
                            @elseif(auth()->user()->role === 'admin')

                                {{-- ADMIN TIDAK BOLEH UBAH SUPER ADMIN --}}
                                @if($user->role !== 'super_admin')

                                    <a href="/users/edit/{{ $user->id }}" class="btn btn-warning btn-sm">Edit</a>

                                    <form action="/users/delete/{{ $user->id }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin hapus user ini?')">
                                            Hapus
                                        </button>
                                    </form>

                                @else
                                    <span class="text-muted">Tidak bisa diubah</span>
                                @endif

                            @endif

                        </td>
                    </tr>
                    @endforeach
                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection