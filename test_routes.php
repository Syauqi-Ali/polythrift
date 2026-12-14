<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$routes = collect(Illuminate\Support\Facades\Route::getRoutes())->filter(function ($route) {
    return in_array('GET', $route->methods()) && !str_contains($route->uri(), '{');
});

$results = [];

// Create or mock a user for auth routes
$user = App\Models\User::first();
if (!$user) {
    $user = App\Models\User::factory()->create();
}

foreach ($routes as $route) {
    $uri = $route->uri();
    
    // Skip external or non-app routes
    if (str_starts_with($uri, '_') || str_starts_with($uri, 'sanctum') || str_starts_with($uri, 'storage')) {
        continue;
    }

    $request = Illuminate\Http\Request::create($uri, 'GET');
    
    // Handle auth if needed
    if (in_array('auth', $route->middleware())) {
        $request->setUserResolver(function () use ($user) {
            return $user;
        });
        Illuminate\Support\Facades\Auth::login($user);
    }

    try {
        $response = $kernel->handle($request);
        $status = $response->getStatusCode();
        $results[] = [
            'uri' => $uri,
            'name' => $route->getName(),
            'status' => $status,
            'error' => $status >= 400 ? 'HTTP '.$status : null
        ];
    } catch (\Throwable $e) {
        $results[] = [
            'uri' => $uri,
            'name' => $route->getName(),
            'status' => 500,
            'error' => $e->getMessage()
        ];
    }
}

echo json_encode($results, JSON_PRETTY_PRINT);
