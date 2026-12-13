<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ProductLandingController extends Controller
{
    public function show(Request $request, string $landing): BinaryFileResponse
    {
        $configuration = config("product-landings.{$landing}");
        abort_unless($configuration, 404);

        $company = $request->attributes->get('currentCompany');
        abort_unless($company?->slug === $configuration['company'], 404);

        $file = public_path($configuration['file']);
        abort_unless(is_file($file), 404);

        return response()->file($file, ['Content-Type' => 'text/html; charset=UTF-8']);
    }
}
