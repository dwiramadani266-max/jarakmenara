@extends('layouts.dashboard')

@section('content')
<div class="container">
    <h2 class="mb-4">Detail User</h2>

    <div class="card shadow-sm">
        <div class="card-body">

            <table class="table table-bordered">
                <tr>
                    <th>Nama</th>
                    <td>{{ $user->name }}</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>{{ $user->email }}</td>
                </tr>
                <tr>
                    <th>Role</th>
                    <td>
                        <span class="badge bg-{{ $user->role === 'admin' ? 'danger' : 'secondary' }}">
                            {{ ucfirst($user->role) }}
                        </span>
                    </td>
                </tr>
                <tr>
                    <th>Dibuat Pada</th>
                    <td>{{ $user->created_at->format('d M Y H:i') }}</td>
                </tr>
                <tr>
                    <th>Diupdate Pada</th>
                    <td>{{ $user->updated_at->format('d M Y H:i') }}</td>
                </tr>
            </table>

            <div class="d-flex justify-content-between mt-3">
                <a href="{{ route('users.index') }}" class="btn btn-secondary">Kembali</a>
                <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning">Edit User</a>
            </div>
        </div>
    </div>
</div>
@endsection