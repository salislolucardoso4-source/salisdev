<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AiKnowledgeBase;
use App\Models\ChatLead;
use App\Models\ContactMessage;
use App\Models\Portfolio;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'portfolios' => Portfolio::count(),
            'knowledge_active' => AiKnowledgeBase::where('is_active', true)->count(),
            'leads_new' => ChatLead::where('status', 'new')->count(),
            'leads_total' => ChatLead::count(),
            'messages_unread' => ContactMessage::where('is_read', false)->count(),
        ];

        $recentLeads = ChatLead::latest()->take(5)->get();
        $recentMessages = ContactMessage::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentLeads', 'recentMessages'));
    }
}
