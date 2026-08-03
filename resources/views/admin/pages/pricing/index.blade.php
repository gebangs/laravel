@extends('admin.layouts.app')

@section('title', 'Pricing Plans')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1>Pricing Plans</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Pricing</li>
            </ol>
        </nav>
    </div>
    <a href="{{ route('admin.pricing.create') }}" class="btn btn-primary">
        <i class="fa fa-plus me-2"></i>Add Plan
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="row">
            @forelse($pricing as $plan)
            <div class="col-md-4 col-sm-6 mb-4">
                <div class="card h-100 {{ $plan->is_featured ?? false ? 'border-primary' : '' }}">
                    @if($plan->is_featured ?? false)
                    <div class="card-header bg-primary text-white text-center">
                        <strong><i class="fa fa-star me-2"></i>Featured Plan</strong>
                    </div>
                    @endif
                    <div class="card-body text-center">
                        <h4 class="card-title">{{ $plan->name }}</h4>
                        <h2 class="text-primary my-3">
                            ${{ number_format($plan->price, 2) }}
                            <small class="text-muted fs-6">/{{ $plan->period ?? 'month' }}</small>
                        </h2>
                        <hr>
                        <ul class="list-unstyled text-start">
                            @php
                                $features = is_string($plan->features) ? json_decode($plan->features, true) ?? [] : ($plan->features ?? []);
                            @endphp
                            @foreach($features as $feature)
                                <li class="mb-2">
                                    <i class="fa fa-check text-success me-2"></i>{{ $feature }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="card-footer bg-white border-0 text-center">
                        <span class="badge {{ $plan->is_active ?? true ? 'badge-success' : 'badge-danger' }} mb-2">
                            {{ $plan->is_active ?? true ? 'Active' : 'Inactive' }}
                        </span>
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('admin.pricing.edit', $plan->id) }}" class="btn btn-info">
                                <i class="fa fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('admin.pricing.destroy', $plan->id) }}" method="POST" 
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
                <i class="fa fa-tags" style="font-size: 60px; opacity: 0.3;"></i>
                <h4 class="mt-3">No Pricing Plans</h4>
                <p>Click "Add Plan" to create your first pricing plan.</p>
            </div>
            @endforelse
        </div>
        
        @if(method_exists($pricing, 'links'))
        <div class="mt-4">
            {{ $pricing->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
