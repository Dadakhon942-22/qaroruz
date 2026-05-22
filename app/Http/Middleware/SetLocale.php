<?php
// app/Http/Middleware/SetLocale.php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class SetLocale
{
    public function handle(Request $request, Closure $next): mixed
    {
        $locale = session('locale', auth()->user()?->locale ?? config('app.locale', 'uz'));
        App::setLocale($locale);
        return $next($request);
    }
}
