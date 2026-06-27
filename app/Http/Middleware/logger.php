<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class logger
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
    }
    public function terminate(Request $request, Response $response): void
    {
        $shortData = Str::limit($request->getContent(), 1000, '... cutted');
        Log::info('user request & server response log', [
            'userRequest' => [
                'url' => $request->fullUrl(),
                'method' => $request->method(),
                'ip' => $request->ip(),
                'post\get' => $request->all(),
                ],
            'response' => [
                'statusCode' => $response->getStatusCode(),
                'content' => $shortData,
            ]
        ]);
}}
