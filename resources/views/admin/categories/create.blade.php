@extends('admin.layout')

@section('title', 'Ajouter une catégorie')

@section('content')
<h1 class="mb-4">Ajouter une catégorie</h1>
<form action="{{ route('admin.categories.store') }}" method="POST" class="card p-4">
    @csrf
    <div class="mb-3">
        <label for="nom" class="form-label">Nom</label>
        <input type="text" name="nom" id="nom" class="form-control" value="{{ old('nom') }}" required>
        @error('nom')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <label for="description" class="form-label">Description</label>
        <textarea name="description" id="description" class="form-control">{{ old('description') }}</textarea>
        @error('description')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>
    <button type="submit" class="btn btn-success">Créer</button>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Annuler</a>
</form>
@endsection 