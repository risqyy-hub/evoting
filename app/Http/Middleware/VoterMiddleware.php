<?php
namespace App\Http\Middleware;
use Closure; use Illuminate\Http\Request; use Symfony\Component\HttpFoundation\Response;
class VoterMiddleware { public function handle(Request $request, Closure $next): Response { return $request->session()->has('voter_id') ? $next($request) : redirect()->route('voter.login'); } }
