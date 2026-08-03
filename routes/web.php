<?php

use Illuminate\Support\Facades\Route;

// Frontend Routes
Route::get('/', function () {
    return view('pages.home');
});

// Admin Routes Group
Route::prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', function () {
        // Mock data for demonstration (replace with real database queries)
        $stats = [
            'services' => 6,
            'portfolio' => 12,
            'team' => 4,
            'messages' => 3
        ];
        
        $recentMessages = []; // Would be: \App\Models\ContactMessage::latest()->limit(5)->get()
        $recentPortfolio = []; // Would be: \App\Models\Portfolio::latest()->limit(4)->get()
        
        return view('admin.pages.dashboard', compact('stats', 'recentMessages', 'recentPortfolio'));
    })->name('dashboard');
    
    // Services Management
    Route::get('/services', function () {
        $services = []; // Would be: \App\Models\Service::orderBy('order')->paginate(10)
        return view('admin.pages.services.index', compact('services'));
    })->name('services.index');
    
    Route::get('/services/create', function () {
        return view('admin.pages.services.create');
    })->name('services.create');
    
    Route::post('/services', function () {
        // Store logic here
        return redirect()->route('admin.services.index')->with('success', 'Service created successfully!');
    })->name('services.store');
    
    Route::get('/services/{id}/edit', function ($id) {
        // Mock service data
        $service = (object)[
            'id' => $id,
            'title' => 'Sample Service',
            'description' => 'This is a sample service description.',
            'icon' => 'fa-laptop',
            'order' => 1,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now()
        ];
        return view('admin.pages.services.edit', compact('service'));
    })->name('services.edit');
    
    Route::put('/services/{id}', function ($id) {
        // Update logic here
        return redirect()->route('admin.services.index')->with('success', 'Service updated successfully!');
    })->name('services.update');
    
    Route::delete('/services/{id}', function ($id) {
        // Delete logic here
        return redirect()->route('admin.services.index')->with('success', 'Service deleted successfully!');
    })->name('services.destroy');
    
    // Portfolio Management
    Route::get('/portfolio', function () {
        $portfolio = []; // Would be: \App\Models\Portfolio::latest()->paginate(9)
        return view('admin.pages.portfolio.index', compact('portfolio'));
    })->name('portfolio.index');
    
    Route::get('/portfolio/create', function () {
        return view('admin.pages.portfolio.create');
    })->name('portfolio.create');
    
    Route::post('/portfolio', function () {
        return redirect()->route('admin.portfolio.index')->with('success', 'Portfolio item created!');
    })->name('portfolio.store');
    
    Route::get('/portfolio/{id}/edit', function ($id) {
        return view('admin.pages.portfolio.edit', ['id' => $id]);
    })->name('portfolio.edit');
    
    Route::put('/portfolio/{id}', function ($id) {
        return redirect()->route('admin.portfolio.index')->with('success', 'Portfolio item updated!');
    })->name('portfolio.update');
    
    Route::delete('/portfolio/{id}', function ($id) {
        return redirect()->route('admin.portfolio.index')->with('success', 'Portfolio item deleted!');
    })->name('portfolio.destroy');
    
    // Team Management
    Route::get('/team', function () {
        $team = []; // Would be: \App\Models\TeamMember::latest()->paginate(8)
        return view('admin.pages.team.index', compact('team'));
    })->name('team.index');
    
    Route::get('/team/create', function () {
        return view('admin.pages.team.create');
    })->name('team.create');
    
    Route::post('/team', function () {
        return redirect()->route('admin.team.index')->with('success', 'Team member added!');
    })->name('team.store');
    
    Route::get('/team/{id}/edit', function ($id) {
        return view('admin.pages.team.edit', ['id' => $id]);
    })->name('team.edit');
    
    Route::put('/team/{id}', function ($id) {
        return redirect()->route('admin.team.index')->with('success', 'Team member updated!');
    })->name('team.update');
    
    Route::delete('/team/{id}', function ($id) {
        return redirect()->route('admin.team.index')->with('success', 'Team member deleted!');
    })->name('team.destroy');
    
    // Events Management
    Route::get('/events', function () {
        $events = []; // Would be: \App\Models\Event::latest()->paginate(10)
        return view('admin.pages.events.index', compact('events'));
    })->name('events.index');
    
    Route::get('/events/create', function () {
        return view('admin.pages.events.create');
    })->name('events.create');
    
    Route::post('/events', function () {
        return redirect()->route('admin.events.index')->with('success', 'Event created!');
    })->name('events.store');
    
    Route::get('/events/{id}/edit', function ($id) {
        return view('admin.pages.events.edit', ['id' => $id]);
    })->name('events.edit');
    
    Route::put('/events/{id}', function ($id) {
        return redirect()->route('admin.events.index')->with('success', 'Event updated!');
    })->name('events.update');
    
    Route::delete('/events/{id}', function ($id) {
        return redirect()->route('admin.events.index')->with('success', 'Event deleted!');
    })->name('events.destroy');
    
    // Pricing Plans Management
    Route::get('/pricing', function () {
        $pricing = []; // Would be: \App\Models\PricingPlan::orderBy('price')->paginate(9)
        return view('admin.pages.pricing.index', compact('pricing'));
    })->name('pricing.index');
    
    Route::get('/pricing/create', function () {
        return view('admin.pages.pricing.create');
    })->name('pricing.create');
    
    Route::post('/pricing', function () {
        return redirect()->route('admin.pricing.index')->with('success', 'Pricing plan created!');
    })->name('pricing.store');
    
    Route::get('/pricing/{id}/edit', function ($id) {
        return view('admin.pages.pricing.edit', ['id' => $id]);
    })->name('pricing.edit');
    
    Route::put('/pricing/{id}', function ($id) {
        return redirect()->route('admin.pricing.index')->with('success', 'Pricing plan updated!');
    })->name('pricing.update');
    
    Route::delete('/pricing/{id}', function ($id) {
        return redirect()->route('admin.pricing.index')->with('success', 'Pricing plan deleted!');
    })->name('pricing.destroy');
    
    // Clients Management
    Route::get('/clients', function () {
        $clients = []; // Would be: \App\Models\Client::latest()->paginate(12)
        return view('admin.pages.clients.index', compact('clients'));
    })->name('clients.index');
    
    Route::get('/clients/create', function () {
        return view('admin.pages.clients.create');
    })->name('clients.create');
    
    Route::post('/clients', function () {
        return redirect()->route('admin.clients.index')->with('success', 'Client added!');
    })->name('clients.store');
    
    Route::get('/clients/{id}/edit', function ($id) {
        return view('admin.pages.clients.edit', ['id' => $id]);
    })->name('clients.edit');
    
    Route::put('/clients/{id}', function ($id) {
        return redirect()->route('admin.clients.index')->with('success', 'Client updated!');
    })->name('clients.update');
    
    Route::delete('/clients/{id}', function ($id) {
        return redirect()->route('admin.clients.index')->with('success', 'Client deleted!');
    })->name('clients.destroy');
    
    // Messages (Contact Form Submissions)
    Route::get('/messages', function () {
        $messages = []; // Would be: \App\Models\ContactMessage::latest()->paginate(15)
        return view('admin.pages.messages.index', compact('messages'));
    })->name('messages.index');
    
    Route::delete('/messages/{id}', function ($id) {
        return redirect()->route('admin.messages.index')->with('success', 'Message deleted!');
    })->name('messages.destroy');
    
    // Settings
    Route::get('/settings', function () {
        return view('admin.pages.settings');
    })->name('settings');
    
    Route::post('/settings', function () {
        return redirect()->route('admin.settings')->with('success', 'Settings saved!');
    })->name('settings.update');
});
