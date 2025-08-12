<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureSessionActive
{
    // 30 minutes (in seconds)
    protected $timeout = 1800;

    public function handle(Request $request, Closure $next)
    {
        // Redirect to login if not logged in
        if (!$request->session()->has('user_id')) {
            return redirect()->route('login')->withErrors(['auth' => 'Please login first.']);
        }

        $last = $request->session()->get('last_activity', time());
        if (time() - $last > $this->timeout) {
            // expire session
            $request->session()->flush();
            return redirect()->route('login')->withErrors(['timeout' => 'Session timed out.']);
        }

        // update last activity
        $request->session()->put('last_activity', time());

        return $next($request);
    }
}
