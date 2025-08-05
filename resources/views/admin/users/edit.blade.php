@extends('admin.layout')

@section('title', 'Éditer utilisateur')

@section('content')
<h1 class="mb-4">Éditer l'utilisateur #{{ $user->id }}</h1>
<form action="{{ route('admin.utilisateurs.update', $user->id) }}" method="POST" class="card p-4">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="name" class="form-label">Nom</label>
        <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $user->name) }}" required>
        @error('name')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $user->email) }}" required>
        @error('email')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <label for="role" class="form-label">Rôle</label>
        <select name="role" id="role" class="form-select" required>
            <option value="client" @selected(old('role', $user->role) == 'client')>Client</option>
            <option value="admin" @selected(old('role', $user->role) == 'admin')>Admin</option>
        </select>
        @error('role')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>
    <button type="submit" class="btn btn-primary">Enregistrer</button>
    <a href="{{ route('admin.utilisateurs.index') }}" class="btn btn-secondary">Annuler</a>
</form>
@endsection 