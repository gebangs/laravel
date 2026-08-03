@extends('admin.layouts.app')

@section('title', 'Settings')

@section('content')
<div class="page-header">
    <h1>Settings</h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">Settings</li>
        </ol>
    </nav>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <i class="fa fa-cog me-2"></i>General Settings
            </div>
            <div class="card-body">
                <form action="{{ route('admin.settings.update') }}" method="POST">
                    @csrf
                    
                    <h5 class="mb-3">Site Information</h5>
                    
                    <div class="mb-3">
                        <label for="site_name" class="form-label">Site Name</label>
                        <input type="text" class="form-control" id="site_name" name="site_name" 
                               value="{{ old('site_name', config('app.name')) }}">
                    </div>
                    
                    <div class="mb-3">
                        <label for="site_email" class="form-label">Contact Email</label>
                        <input type="email" class="form-control" id="site_email" name="site_email" 
                               value="{{ old('site_email', config('mail.from.address')) }}">
                    </div>
                    
                    <div class="mb-3">
                        <label for="site_description" class="form-label">Site Description</label>
                        <textarea class="form-control" id="site_description" name="site_description" rows="3">{{ old('site_description') }}</textarea>
                    </div>
                    
                    <hr class="my-4">
                    
                    <h5 class="mb-3">Social Media Links</h5>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="social_facebook" class="form-label">
                                <i class="fa fa-facebook me-2"></i>Facebook URL
                            </label>
                            <input type="url" class="form-control" id="social_facebook" name="social_facebook" 
                                   value="{{ old('social_facebook') }}">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="social_twitter" class="form-label">
                                <i class="fa fa-twitter me-2"></i>Twitter URL
                            </label>
                            <input type="url" class="form-control" id="social_twitter" name="social_twitter" 
                                   value="{{ old('social_twitter') }}">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="social_linkedin" class="form-label">
                                <i class="fa fa-linkedin me-2"></i>LinkedIn URL
                            </label>
                            <input type="url" class="form-control" id="social_linkedin" name="social_linkedin" 
                                   value="{{ old('social_linkedin') }}">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="social_instagram" class="form-label">
                                <i class="fa fa-instagram me-2"></i>Instagram URL
                            </label>
                            <input type="url" class="form-control" id="social_instagram" name="social_instagram" 
                                   value="{{ old('social_instagram') }}">
                        </div>
                    </div>
                    
                    <hr class="my-4">
                    
                    <h5 class="mb-3">Contact Information</h5>
                    
                    <div class="mb-3">
                        <label for="contact_phone" class="form-label">Phone Number</label>
                        <input type="text" class="form-control" id="contact_phone" name="contact_phone" 
                               value="{{ old('contact_phone') }}">
                    </div>
                    
                    <div class="mb-3">
                        <label for="contact_address" class="form-label">Address</label>
                        <textarea class="form-control" id="contact_address" name="contact_address" rows="2">{{ old('contact_address') }}</textarea>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save me-2"></i>Save Settings
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <i class="fa fa-info-circle me-2"></i>System Information
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr>
                        <td><strong>Laravel Version:</strong></td>
                        <td>{{ app()->version() }}</td>
                    </tr>
                    <tr>
                        <td><strong>PHP Version:</strong></td>
                        <td>{{ phpversion() }}</td>
                    </tr>
                    <tr>
                        <td><strong>Environment:</strong></td>
                        <td>{{ app()->environment() }}</td>
                    </tr>
                    <tr>
                        <td><strong>Timezone:</strong></td>
                        <td>{{ config('app.timezone') }}</td>
                    </tr>
                    <tr>
                        <td><strong>Debug Mode:</strong></td>
                        <td>
                            @if(config('app.debug'))
                                <span class="badge badge-warning">Enabled</span>
                            @else
                                <span class="badge badge-success">Disabled</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header">
                <i class="fa fa-wrench me-2"></i>Maintenance
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <button class="btn btn-outline-warning" onclick="return confirm('Clear application cache?')">
                        <i class="fa fa-trash me-2"></i>Clear Cache
                    </button>
                    <button class="btn btn-outline-info" onclick="return confirm('Clear view cache?')">
                        <i class="fa fa-eye me-2"></i>Clear View Cache
                    </button>
                    <button class="btn btn-outline-danger" onclick="return confirm('Clear all cached data?')">
                        <i class="fa fa-broom me-2"></i>Clear All Cache
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
