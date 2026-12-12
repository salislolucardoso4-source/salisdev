<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChatLead;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeadManagementController extends Controller
{
    public function leads(): View
    {
        $leads = ChatLead::latest()->paginate(15);
        return view('admin.leads.index', compact('leads'));
    }

    public function updateLeadStatus(Request $request, ChatLead $lead): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:new,in_discussion,proposal_sent,contacted,won,closed'],
        ]);

        $lead->update($validated);

        return back()->with('success', 'Lead status updated.');
    }

    public function destroyLead(ChatLead $lead): RedirectResponse
    {
        $lead->delete();
        return back()->with('success', 'Lead deleted.');
    }

    public function messages(): View
    {
        $messages = ContactMessage::latest()->paginate(15);
        return view('admin.messages.index', compact('messages'));
    }

    public function toggleMessageRead(ContactMessage $message): RedirectResponse
    {
        $message->update(['is_read' => ! $message->is_read]);
        return back()->with('success', 'Message status updated.');
    }

    public function destroyMessage(ContactMessage $message): RedirectResponse
    {
        $message->delete();
        return back()->with('success', 'Contact message deleted.');
    }
}
