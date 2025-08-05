@extends('admin.layout')

@section('title', 'Utilisateurs')

@section('content')
<h1 class="mb-4">Gestion des utilisateurs</h1>
<table class="table table-bordered table-hover">
    <thead class="table-light">
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Email</th>
            <th>Rôle</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ ucfirst($user->role) }}</td>
                <td>
                    <a href="{{ route('admin.utilisateurs.show', $user->id) }}" class="btn btn-info btn-sm">Voir</a>
                    <a href="{{ route('admin.utilisateurs.edit', $user->id) }}" class="btn btn-primary btn-sm">Éditer</a>
                    <form action="{{ route('admin.utilisateurs.destroy', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cet utilisateur ?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Supprimer</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center">Aucun utilisateur trouvé.</td></tr>
        @endforelse
    </tbody>
</table>
{{ $users->links() }}
@endsection 