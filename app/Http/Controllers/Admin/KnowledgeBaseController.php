<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AiKnowledgeBase;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KnowledgeBaseController extends Controller
{
    public function index(): View
    {
        $items = AiKnowledgeBase::latest()->get();
        return view('admin.knowledge.index', compact('items'));
    }

    public function create(): View
    {
        return view('admin.knowledge.form', ['item' => new AiKnowledgeBase(['is_active' => true])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'topic' => ['required', 'string', 'max:180'],
            'content' => ['required', 'string'],
        ]);
        $data['is_active'] = $request->boolean('is_active');

        AiKnowledgeBase::create($data);

        return redirect()->route('admin.knowledge.index')->with('success', 'AI Knowledge entry created.');
    }

    public function edit(AiKnowledgeBase $knowledge): View
    {
        return view('admin.knowledge.form', ['item' => $knowledge]);
    }

    public function update(Request $request, AiKnowledgeBase $knowledge): RedirectResponse
    {
        $data = $request->validate([
            'topic' => ['required', 'string', 'max:180'],
            'content' => ['required', 'string'],
        ]);
        $data['is_active'] = $request->boolean('is_active');

        $knowledge->update($data);

        return redirect()->route('admin.knowledge.index')->with('success', 'AI Knowledge entry updated.');
    }

    public function destroy(AiKnowledgeBase $knowledge): RedirectResponse
    {
        $knowledge->delete();
        return redirect()->route('admin.knowledge.index')->with('success', 'AI Knowledge entry deleted.');
    }
}
