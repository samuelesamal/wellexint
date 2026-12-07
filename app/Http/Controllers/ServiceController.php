<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ServiceController extends Controller
{
    public function show(string $slug): View
    {
        $service = config("site.services.$slug") ?? abort(404);

        return view('services.show', compact('service'));
    }
}
