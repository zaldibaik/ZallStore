@extends('layouts.app')

@section('content')

<div class="container mt-5">

    <div class="card shadow">
        <div class="card-header bg-warning">
            <h4>Edit User</h4>
        </div>

        <div class="card-body">
            <form action="/users/update/{{ $user->id }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Nama</label>
                    <input type="text" name="name" class="form-control" value="{{ $user->name }}">
                </div>

                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="{{ $user->email }}">
                </div>

                <div class="mb-3">
                    <label>Role</label>
                    <select name="role" class="form-control">
                        <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>User</option>
                        <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                </div>

                <button class="btn btn-success">Update</button>
                <a href="/users" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>

</div>

@endsection