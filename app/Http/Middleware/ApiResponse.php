<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Resources\ResponseWrapResource;

class ApiResponse
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $request->headers->set('Accept', 'application/json');

        $response = $next($request);

        $content = json_decode($response->getContent(), true);
        $success = (bool)$response->isSuccessful();
        $error = '';

        if (!$success) {
            $error = $content['message'] ?? $content['meta']['error'] ?? '';
            $content = [];
        }

        // $response->setContent(ResponseWrapResource::make([
        //     'success' => $success,
        //     'error' => $error,
        //     'content' => $content,
        // ])->response());

        $response->setContent(json_encode(
            array_merge([
                'meta' => [
                    'success' => $success,
                    'error' => $error
                ],
            ],
            $content)
        ));

        return $response;
    }
}
