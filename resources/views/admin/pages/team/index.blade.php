@extends('admin.layouts.app')

@section('title', 'Team Management')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1>Team Members</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Team</li>
            </ol>
        </nav>
    </div>
    <a href="{{ route('admin.team.create') }}" class="btn btn-primary">
        <i class="fa fa-plus me-2"></i>Add Member
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="row">
            @forelse($team as $member)
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="card h-100 text-center">
                    <img src="{{ asset('assets/images/team/' . ($member->image ?? 'team1.jpg')) }}" 
                         class="card-img-top" alt="{{ $member->name }}" 
                         style="height: 250px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title">{{ $member->name }}</h5>
                        <p class="card-text text-muted">{{ $member->position }}</p>
                        <div class="d-flex justify-content-center gap-2">
                            @if($member->social_twitter ?? null)
                                <a href="{{ $member->social_twitter }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                    <i class="fa fa-twitter"></i>
                                </a>
                            @endif
                            @if($member->social_facebook ?? null)
                                <a href="{{ $member->social_facebook }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                    <i class="fa fa-facebook"></i>
                                </a>
                            @endif
                            @if($member->social_linkedin ?? null)
                                <a href="{{ $member->social_linkedin }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                    <i class="fa fa-linkedin"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                    <div class="card-footer bg-white border-0">
                        <div class="btn-group btn-group-sm w-100">
                            <a href="{{ route('admin.team.edit', $member->id) }}" class="btn btn-info">
                                <i class="fa fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('admin.team.destroy', $member->id) }}" method="POST" 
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
                <i class="fa fa-users" style="font-size: 60px; opacity: 0.3;"></i>
                <h4 class="mt-3">No Team Members</h4>
                <p>Click "Add Member" to create your first team member.</p>
            </div>
            @endforelse
        </div>
        
        @if(method_exists($team, 'links'))
        <div class="mt-4">
            {{ $team->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
