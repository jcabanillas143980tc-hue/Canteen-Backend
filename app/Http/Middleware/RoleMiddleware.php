<?php
// ==================== RoleMiddleware.php ====================
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware {
    /**
     * Usage in routes: ->middleware('role:admin')
     *                  ->middleware('role:admin,cashier')
     */
    public function handle(Request $request, Closure $next, string ...$roles): mixed {
        if (!$request->user()) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }
        if (!in_array($request->user()->role, $roles)) {
            return response()->json(['message' => 'Unauthorized. Insufficient permissions.'], 403);
        }
        return $next($request);
    }
}