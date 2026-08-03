<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Details - Admin</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; padding: 20px; }
        .header { background: #333; color: white; padding: 20px; margin-bottom: 20px; }
        .header h1 { font-size: 24px; }
        .card { background: white; padding: 30px; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .btn { display: inline-block; padding: 10px 20px; text-decoration: none; border-radius: 5px; cursor: pointer; border: none; font-size: 14px; }
        .btn-primary { background: #007bff; color: white; }
        .btn-secondary { background: #6c757d; color: white; }
        .btn-warning { background: #ffc107; color: #333; }
        .back-link { display: inline-block; margin-bottom: 15px; color: #007bff; text-decoration: none; }
        .back-link:hover { text-decoration: underline; }
        .detail-row { display: flex; padding: 15px 0; border-bottom: 1px solid #eee; }
        .detail-row:last-child { border-bottom: none; }
        .detail-label { width: 200px; font-weight: bold; color: #555; }
        .detail-value { flex: 1; color: #333; }
        .badge { padding: 5px 10px; border-radius: 3px; font-size: 12px; }
        .badge-success { background: #28a745; color: white; }
        .badge-secondary { background: #6c757d; color: white; }
        .actions { margin-top: 20px; display: flex; gap: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="container">
            <h1>User Details</h1>
        </div>
    </div>

    <div class="container">
        <a href="{{ route('admin.dashboard') }}" class="back-link">&larr; Back to Dashboard</a>

        <div class="card">
            <div class="detail-row">
                <div class="detail-label">ID</div>
                <div class="detail-value">{{ $user->id }}</div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Name</div>
                <div class="detail-value">{{ $user->name }}</div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Email</div>
                <div class="detail-value">{{ $user->email }}</div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Role</div>
                <div class="detail-value">
                    @if($user->is_admin)
                        <span class="badge badge-success">Admin</span>
                    @else
                        <span class="badge badge-secondary">User</span>
                    @endif
                </div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Email Verified</div>
                <div class="detail-value">
                    {{ $user->email_verified_at ? $user->email_verified_at->format('Y-m-d H:i:s') : 'Not verified' }}
                </div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Created At</div>
                <div class="detail-value">{{ $user->created_at->format('Y-m-d H:i:s') }}</div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Updated At</div>
                <div class="detail-value">{{ $user->updated_at->format('Y-m-d H:i:s') }}</div>
            </div>

            <div class="actions">
                <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-primary">Edit User</a>
                <form action="{{ route('admin.users.toggle-admin', $user) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-warning">
                        {{ $user->is_admin ? 'Remove Admin' : 'Make Admin' }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
