@extends('layouts.app')

@section('content')

<div class="container mt-5">

    <div class="card shadow">
        <div class="card-header bg-dark text-white">
            <h4>➕ Tambah User</h4>
        </div>

        <div class="card-body">

            <form action="/users/store" method="POST">
                @csrf

                <!-- NAME -->
                <div class="mb-3">
                    <label>Nama</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <!-- EMAIL -->
                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <!-- PASSWORD -->
                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <!-- ROLE -->
                <div class="mb-3">
                    <label>Role</label>
                    <select name="role" class="form-control" required>

                        <option value="user">User</option>
                        <option value="admin">Admin</option>

                        {{-- hanya super admin --}}
                        @if(auth()->user()->role === 'super_admin')
                        <option value="super_admin">Super Admin</option>
                        @endif

                    </select>
                </div>

                <button class="btn btn-success">Simpan</button>
                <a href="/users" class="btn btn-secondary">Kembali</a>

            </form>

        </div>
    </div>

</div>

@endsection