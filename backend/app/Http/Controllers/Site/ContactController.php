<?php

namespace App\Http\Controllers\Site;

use Illuminate\Contracts\View\View;

class ContactController
{
    public function __invoke(): View
    {
        return view('site.contact');
    }
}
