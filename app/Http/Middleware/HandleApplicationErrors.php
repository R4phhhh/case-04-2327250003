<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Symfony\Component\HttpFoundation\Response;

class HandleApplicationErrors
{
    public function handle(Request $request, Closure $next): Response
    {
        try {
            return $next($request);
        } catch (\Throwable $e) {
            if (
                $e instanceof QueryException ||
                $e instanceof \PDOException
            ) {
                return response()->view('errors.alert', [
                    'message' => 'Terjadi masalah pada aplikasi! Koneksi database gagal.'
                ], 500);
            }

            throw $e;
        }
    }
}