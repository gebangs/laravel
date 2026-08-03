@extends('admin.layouts.app')

@section('title', 'Clients Management')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1>Clients</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Clients</li>
            </ol>
        </nav>
    </div>
    <a href="{{ route('admin.clients.create') }}" class="btn btn-primary">
        <i class="fa fa-plus me-2"></i>Add Client
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="row">
            @forelse($clients as $client)
            <div class="col-lg-2 col-md-3 col-sm-4 col-6 mb-4">
                <div class="card h-100 text-center">
                    <div class="card-body">
                        <img src="{{ asset('assets/images/clients/' . ($client->logo ?? 'client1.png')) }}" 
                             alt="{{ $client->name }}" 
                             style="max-width: 100%; height: 80px; object-fit: contain;">
                        <h6 class="card-title mt-3">{{ $client->name }}</h6>
                        @if($client->website ?? null)
                            <a href="{{ $client->website }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                <i class="fa fa-external-link"></i> Visit
                            </a>
                        @endif
                    </div>
                    <div class="card-footer bg-white border-0">
                        <div class="btn-group btn-group-sm w-100">
                            <a href="{{ route('admin.clients.edit', $client->id) }}" class="btn btn-info">
                                <i class="fa fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.clients.destroy', $client->id) }}" method="POST" 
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
                <i class="fa fa-handshake-o" style="font-size: 60px; opacity: 0.3;"></i>
                <h4 class="mt-3">No Clients</h4>
                <p>Click "Add Client" to add your first client logo.</p>
            </div>
            @endforelse
        </div>
        
        @if(method_exists($clients, 'links'))
        <div class="mt-4">
            {{ $clients->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
