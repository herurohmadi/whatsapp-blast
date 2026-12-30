<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Services\BlastService;
use App\Services\WhatsAppGateway;

class HelpController extends Controller
{
    public function index(BlastService $blast, WhatsAppGateway $wa)
    {
        return view('help.index', [
            'settings' => Setting::allValues(),
            'remaining' => $blast->remainingToday(),
            'waStatus' => $wa->status(),
        ]);
    }
}
