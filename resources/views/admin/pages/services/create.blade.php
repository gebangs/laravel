@extends('admin.layouts.app')

@section('title', 'Create Service')

@section('content')
<div class="page-header">
    <h1>Create New Service</h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.services.index') }}">Services</a></li>
            <li class="breadcrumb-item active" aria-current="page">Create</li>
        </ol>
    </nav>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.services.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" 
                               id="title" name="title" value="{{ old('title') }}" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="4" required>{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="icon" class="form-label">Icon (Font Awesome Class)</label>
                            <input type="text" class="form-control @error('icon') is-invalid @enderror" 
                                   id="icon" name="icon" value="{{ old('icon', 'fa-cog') }}" 
                                   placeholder="e.g., fa-laptop">
                            <small class="text-muted">Use Font Awesome classes like: fa-laptop, fa-mobile, fa-cloud</small>
                            @error('icon')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="order" class="form-label">Display Order</label>
                            <input type="number" class="form-control @error('order') is-invalid @enderror" 
                                   id="order" name="order" value="{{ old('order', 0) }}">
                            @error('order')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="is_active" 
                                   name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">Active</label>
                        </div>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save me-2"></i>Save Service
                        </button>
                        <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">
                            <i class="fa fa-times me-2"></i>Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <i class="fa fa-info-circle me-2"></i>Tips
            </div>
            <div class="card-body">
                <h6>Icon Selection</h6>
                <p class="small text-muted mb-3">Choose from Font Awesome icons. Popular choices:</p>
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <span class="badge bg-light text-dark"><i class="fa fa-laptop"></i> fa-laptop</span>
                    <span class="badge bg-light text-dark"><i class="fa fa-mobile"></i> fa-mobile</span>
                    <span class="badge bg-light text-dark"><i class="fa fa-cloud"></i> fa-cloud</span>
                    <span class="badge bg-light text-dark"><i class="fa fa-code"></i> fa-code</span>
                    <span class="badge bg-light text-dark"><i class="fa fa-paint-brush"></i> fa-paint-brush</span>
                    <span class="badge bg-light text-dark"><i class="fa fa-bullhorn"></i> fa-bullhorn</span>
                </div>
                <p class="small text-muted mb-0">Visit <a href="https://fontawesome.com/v4.7.0/icons/" target="_blank">Font Awesome</a> for more icons.</p>
            </div>
        </div>
    </div>
</div>
@endsection
