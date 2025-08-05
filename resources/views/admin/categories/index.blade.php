@extends('admin.layout')

@section('title', 'Catégories')

@push('styles')
<style>
    body, .admin-content {
        background: linear-gradient(135deg, #e0e7ff 0%, #f0abfc 100%) !important;
    }
    .cat-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        flex-wrap: wrap;
    }
    .cat-title {
        font-size: 2rem;
        font-weight: 700;
        color: #222;
        margin-bottom: 0.5rem;
    }
    .cat-btn {
        background: #f5f5f5;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        color: #222;
        font-weight: 500;
        padding: 0.7rem 1.5rem;
        font-size: 1rem;
        text-decoration: none;
        transition: background 0.2s, color 0.2s;
    }
    .cat-btn:hover {
        background: #e5e7eb;
        color: #111;
    }
    .cat-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(270px, 1fr));
        gap: 2rem;
        margin-bottom: 2rem;
    }
    .cat-card {
        background: #fff;
        border-radius: 18px;
        border: 1px solid #f1f1f1;
        box-shadow: none;
        padding: 2rem 1.5rem 1.5rem 1.5rem;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-height: 180px;
        transition: box-shadow 0.2s, transform 0.2s;
    }
    .cat-card:hover {
        box-shadow: 0 4px 24px 0 rgba(80, 80, 180, 0.10);
        transform: translateY(-4px) scale(1.02);
    }
    .cat-card-title {
        font-size: 1.15rem;
        font-weight: 600;
        color: #3730a3;
        margin-bottom: 0.5rem;
        letter-spacing: 0.2px;
    }
    .cat-card-desc {
        color: #666;
        font-size: 1rem;
        margin-bottom: 1.2rem;
        flex: 1;
    }
    .cat-actions {
        display: flex;
        gap: 0.5rem;
        margin-top: 0.5rem;
    }
    .cat-action-btn {
        border-radius: 8px;
        font-size: 0.95rem;
        font-weight: 500;
        padding: 0.5rem 1.1rem;
        border: none;
        background: #f5f5f5;
        color: #222;
        transition: background 0.2s, color 0.2s;
    }
    .cat-action-btn.edit {
        background: #e0e7ff;
        color: #3730a3;
    }
    .cat-action-btn.edit:hover {
        background: #c7d2fe;
        color: #312e81;
    }
    .cat-action-btn.delete {
        background: #fee2e2;
        color: #b91c1c;
    }
    .cat-action-btn.delete:hover {
        background: #fecaca;
        color: #7f1d1d;
    }
    .cat-card-id {
        font-size: 0.9rem;
        color: #b0b0b0;
        margin-bottom: 0.3rem;
    }
    @media (max-width: 700px) {
        .cat-header { flex-direction: column; align-items: flex-start; gap: 1rem; }
        .cat-title { font-size: 1.3rem; }
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="cat-header">
        <div class="cat-title">Gestion des catégories</div>
        <a href="{{ route('admin.categories.create') }}" class="cat-btn">Ajouter une catégorie</a>
    </div>
    <div class="cat-grid">
        @forelse($categories as $category)
            <div class="cat-card">
                <div class="cat-card-id">#{{ $category->id }}</div>
                <div class="cat-card-title">{{ $category->nom }}</div>
                <div class="cat-card-desc">{{ $category->description }}</div>
                <div class="cat-actions">
                    <a href="{{ route('admin.categories.edit', $category->id) }}" class="cat-action-btn edit">Éditer</a>
                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cette catégorie ?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="cat-action-btn delete">Supprimer</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="text-center text-muted" style="grid-column: 1/-1;">Aucune catégorie trouvée.</div>
        @endforelse
    </div>
    <div class="mt-3">
        {{ $categories->links() }}
    </div>
</div>
@endsection 