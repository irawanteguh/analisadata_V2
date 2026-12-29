<?php

namespace App\Modules\Dashboard\Controllers;

use App\Controllers\BaseController;

class Dashboard extends BaseController
{
    public function index(): string
    {
        $contents = view('App\Modules\Dashboard\Views\v_dashboard');

        return view('Template/light-aside', ['contents' => $contents]);
    }
}
