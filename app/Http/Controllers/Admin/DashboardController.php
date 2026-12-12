<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AiKnowledgeBase;
use App\Models\BlogPost;
use App\Models\ChatLead;
use App\Models\ChatLog;
use App\Models\ContactMessage;
use App\Models\Portfolio;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'portfolios' => Portfolio::count(),
            'blog_posts' => BlogPost::where('is_published', true)->count(),
            'knowledge_active' => AiKnowledgeBase::where('is_active', true)->count(),
            'chats_today' => ChatLog::whereDate('created_at', today())->count(),
            'chats_month' => ChatLog::where('created_at', '>=', now()->subDays(30))->count(),
            'leads_new' => ChatLead::where('status', 'new')->count(),
            'leads_total' => ChatLead::count(),
            'messages_unread' => ContactMessage::where('is_read', false)->count(),
        ];

        // 7-day trend for Chart.js
        $days = collect(range(6, 0))->map(fn (int $offset) => Carbon::today()->subDays($offset));
        $trendLabels = $days->map(fn (Carbon $d) => $d->format('M d'))->all();
        $chatTrend = $days->map(fn (Carbon $d) => ChatLog::whereDate('created_at', $d)->count())->all();
        $inquiryTrend = $days->map(fn (Carbon $d) => ContactMessage::whereDate('created_at', $d)->count() + ChatLead::whereDate('created_at', $d)->count())->all();

        // Topic breakdown for Chart.js doughnut
        $topicRows = ChatLog::select('detected_topic', DB::raw('count(*) as total'))
            ->groupBy('detected_topic')
            ->orderByDesc('total')
            ->get();

        $topicLabels = $topicRows->pluck('detected_topic')->map(fn ($t) => ucwords(str_replace('_', ' ', $t)))->all();
        $topicCounts = $topicRows->pluck('total')->all();
        if (empty($topicLabels)) {
            $topicLabels = ['Mobile Apps', 'AI Solutions', 'Network & Security', 'Pricing / Quote'];
            $topicCounts = [0, 0, 0, 0];
        }

        $topPortfolios = Portfolio::orderByDesc('views')->orderBy('sort_order')->take(5)->get();
        $recentLeads = ChatLead::latest()->take(5)->get();
        $recentMessages = ContactMessage::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'stats',
            'trendLabels',
            'chatTrend',
            'inquiryTrend',
            'topicLabels',
            'topicCounts',
            'topPortfolios',
            'recentLeads',
            'recentMessages'
        ));
    }
}
