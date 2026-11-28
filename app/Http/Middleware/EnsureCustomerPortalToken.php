<?php

namespace App\Http\Middleware;

use App\Models\Customer;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCustomerPortalToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $actor = $request->user();

        if (! $actor instanceof Customer || ! $actor->tokenCan('customer-portal') || ! $actor->portal_enabled) {
            return response()->json([
                'message' => 'Customer portal authentication or active portal access required.',
            ], 403);
        }

        return $next($request);
    }
}
