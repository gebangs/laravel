@extends('admin.layouts.app')

@section('title', 'Portfolio Management')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1>Portfolio</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Portfolio</li>
            </ol>
        </nav>
    </div>
    <a href="{{ route('admin.portfolio.create') }}" class="btn btn-primary">
        <i class="fa fa-plus me-2"></i>Add New Item
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="row">
            @forelse($portfolio as $item)
            <div class="col-md-4 col-sm-6 mb-4">
                <div class="card h-100">
                    <img src="{{ asset('assets/images/work/' . ($item->image ?? 'work1.jpg')) }}" 
                         class="card-img-top" alt="{{ $item->title }}" 
                         style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title">{{ $item->title }}</h5>
                        <p class="card-text text-muted small">{{ $item->category ?? 'General' }}</p>
                        <p class="card-text">{{ Str::limit($item->description, 80) }}</p>
                    </div>
                    <div class="card-footer bg-white border-0 d-flex justify-content-between">
                        <span class="badge {{ $item->is_active ?? true ? 'badge-success' : 'badge-danger' }}">
                            {{ $item->is_active ?? true ? 'Active' : 'Inactive' }}
                        </span>
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('admin.portfolio.edit', $item->id) }}" class="btn btn-info">
                                <i class="fa fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.portfolio.destroy', $item->id) }}" method="POST" 
                                  onsubmit="return confirm('Are you sure?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center text-muted py-5">
                <i class="fa fa-folder-open" style="font-size: 60px; opacity: 0.3;"></i>
                <h4 class="mt-3">No Portfolio Items</h4>
                <p>Click "Add New Item" to create your first portfolio item.</p>
            </div>
            @endforelse
        </div>
        
        @if(method_exists($portfolio, 'links'))
        <div class="mt-4">
            {{ $portfolio->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
