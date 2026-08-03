@extends('admin.layouts.app')

@section('title', 'Messages')

@section('content')
<div class="page-header">
    <h1>Contact Messages</h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">Messages</li>
        </ol>
    </nav>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Subject</th>
                        <th>Message</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th style="width: 120px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($messages as $message)
                    <tr class="{{ !$message->is_read ?? true ? 'table-light' : '' }}">
                        <td>
                            <strong>{{ $message->name }}</strong>
                        </td>
                        <td>
                            <a href="mailto:{{ $message->email }}">{{ $message->email }}</a>
                        </td>
                        <td>{{ Str::limit($message->subject ?? 'No Subject', 30) }}</td>
                        <td>
                            <button class="btn btn-sm btn-link text-start" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#messageModal{{ $message->id }}">
                                {{ Str::limit($message->message, 40) }}
                            </button>
                        </td>
                        <td>{{ $message->created_at->format('M d, Y H:i') }}</td>
                        <td>
                            @if($message->is_read ?? false)
                                <span class="badge badge-success">Read</span>
                            @else
                                <span class="badge badge-warning">New</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="mailto:{{ $message->email }}" class="btn btn-info" title="Reply">
                                    <i class="fa fa-reply"></i>
                                </a>
                                <form action="{{ route('admin.messages.destroy', $message->id) }}" method="POST" 
                                      onsubmit="return confirm('Delete this message?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" title="Delete">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    
                    <!-- Message Detail Modal -->
                    <div class="modal fade" id="messageModal{{ $message->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Message Details</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <p><strong>From:</strong> {{ $message->name }} ({{ $message->email }})</p>
                                    <p><strong>Subject:</strong> {{ $message->subject ?? 'No Subject' }}</p>
                                    <hr>
                                    <p>{{ $message->message }}</p>
                                </div>
                                <div class="modal-footer">
                                    <a href="mailto:{{ $message->email }}?subject=Re: {{ $message->subject ?? '' }}" 
                                       class="btn btn-primary">
                                        <i class="fa fa-reply me-2"></i>Reply via Email
                                    </a>
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-5">
                            <i class="fa fa-inbox" style="font-size: 50px; opacity: 0.3;"></i>
                            <h4 class="mt-3">No Messages Yet</h4>
                            <p>Messages from the contact form will appear here.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if(method_exists($messages, 'links'))
        <div class="mt-4">
            {{ $messages->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
