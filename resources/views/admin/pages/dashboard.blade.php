@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="page-header">
    <h1>Dashboard</h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
        </ol>
    </nav>
</div>

<!-- Stats Cards -->
<div class="row">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card">
            <div class="stats-info">
                <h3>{{ $stats['services'] ?? 0 }}</h3>
                <p>Total Services</p>
            </div>
            <div class="stats-icon primary">
                <i class="fa fa-briefcase"></i>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card">
            <div class="stats-info">
                <h3>{{ $stats['portfolio'] ?? 0 }}</h3>
                <p>Portfolio Items</p>
            </div>
            <div class="stats-icon success">
                <i class="fa fa-folder-open"></i>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card">
            <div class="stats-info">
                <h3>{{ $stats['team'] ?? 0 }}</h3>
                <p>Team Members</p>
            </div>
            <div class="stats-icon warning">
                <i class="fa fa-users"></i>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card">
            <div class="stats-info">
                <h3>{{ $stats['messages'] ?? 0 }}</h3>
                <p>New Messages</p>
            </div>
            <div class="stats-icon danger">
                <i class="fa fa-envelope"></i>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity & Quick Actions -->
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Recent Messages</span>
                <a href="{{ route('admin.messages.index') }}" class="btn btn-sm btn-primary">View All</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Subject</th>
                                <th>Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentMessages ?? [] as $message)
                            <tr>
                                <td>{{ $message->name }}</td>
                                <td>{{ $message->email }}</td>
                                <td>{{ Str::limit($message->subject, 30) }}</td>
                                <td>{{ $message->created_at->format('M d, Y') }}</td>
                                <td>
                                    @if($message->is_read)
                                        <span class="badge badge-success">Read</span>
                                    @else
                                        <span class="badge badge-warning">New</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    <i class="fa fa-inbox" style="font-size: 40px; opacity: 0.3;"></i>
                                    <p class="mt-2">No messages yet</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                Quick Actions
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.services.create') }}" class="btn btn-primary">
                        <i class="fa fa-plus me-2"></i>Add New Service
                    </a>
                    <a href="{{ route('admin.portfolio.create') }}" class="btn btn-primary">
                        <i class="fa fa-plus me-2"></i>Add Portfolio Item
                    </a>
                    <a href="{{ route('admin.team.create') }}" class="btn btn-primary">
                        <i class="fa fa-plus me-2"></i>Add Team Member
                    </a>
                    <a href="{{ route('admin.events.create') }}" class="btn btn-primary">
                        <i class="fa fa-plus me-2"></i>Add Event
                    </a>
                    <a href="{{ route('admin.pricing.create') }}" class="btn btn-primary">
                        <i class="fa fa-plus me-2"></i>Add Pricing Plan
                    </a>
                </div>
                
                <hr class="my-4">
                
                <div class="card bg-light">
                    <div class="card-body">
                        <h6 class="card-title"><i class="fa fa-info-circle me-2"></i>System Info</h6>
                        <p class="card-text small mb-0">
                            <strong>Laravel Version:</strong> {{ app()->version() }}<br>
                            <strong>PHP Version:</strong> {{ phpversion() }}<br>
                            <strong>Environment:</strong> {{ app()->environment() }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Portfolio Items -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Recent Portfolio Items</span>
                <a href="{{ route('admin.portfolio.index') }}" class="btn btn-sm btn-primary">View All</a>
            </div>
            <div class="card-body">
                <div class="row">
                    @forelse($recentPortfolio ?? [] as $item)
                    <div class="col-md-3 col-sm-6 mb-4">
                        <div class="card h-100">
                            <img src="{{ asset('assets/images/work/' . ($item->image ?? 'work1.jpg')) }}" 
                                 class="card-img-top" alt="{{ $item->title }}" 
                                 style="height: 150px; object-fit: cover;">
                            <div class="card-body p-3">
                                <h6 class="card-title">{{ $item->title }}</h6>
                                <p class="card-text small text-muted">{{ $item->category ?? 'General' }}</p>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-12 text-center text-muted py-4">
                        <i class="fa fa-folder-open" style="font-size: 40px; opacity: 0.3;"></i>
                        <p class="mt-2">No portfolio items yet</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
