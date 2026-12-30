<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\CampaignRecipient;
use App\Models\Contact;
use App\Services\WhatsAppGateway;

class DashboardController extends Controller
{
    public function index(WhatsAppGateway $wa)
    {
        $stats = [
            'kontak' => Contact::count(),
            'campaign' => Campaign::count(),
            'terkirim' => CampaignRecipient::where('status', 'sent')->where('simulated', false)->count(),
            'gagal' => CampaignRecipient::where('status', 'failed')->where('simulated', false)->count(),
        ];

        $waStatus = $wa->status();

        return view('dashboard', compact('stats', 'waStatus'));
    }
}
