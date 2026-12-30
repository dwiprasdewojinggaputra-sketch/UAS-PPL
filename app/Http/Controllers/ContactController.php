<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(): View
    {
        $contactInfo = [
            'address' => 'Jl. Kalibener, Purwanegara, Kec. Purwokerto Timur, Kab. Banyumas, Jawa Tengah',
            'phone' => '+62 822 2074 9747',
            'whatsapp' => '+62 822 2074 9747',
            'email' => 'kontak@dilesin.com',
            'hours' => 'Senin - Sabtu: 08.00 - 20.00 WIB | Minggu: 09.00 - 16.00 WIB',
        ];

        return view('pages.contact', compact('contactInfo'));
    }
}
