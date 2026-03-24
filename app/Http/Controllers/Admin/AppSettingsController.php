<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AppSettingsController extends Controller
{
    public function __invoke(Request $request)
    {
        if (!$request->user()?->isSuperAdmin()) {
            abort(403);
        }

        return view('admin.settings');
    }
}
