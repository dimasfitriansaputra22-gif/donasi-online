<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CampaignController extends Controller
{
    public function index()
    {
        $campaigns = Campaign::withCount('donations')->orderBy('created_at', 'desc')->get();
        return view('admin.campaigns.index', compact('campaigns'));
    }

    public function create()
    {
        return view('admin.campaigns.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'         => 'required|string|max:255',
            'description'   => 'required|string',
            'target_amount' => 'required|numeric|min:1',
            'end_date'      => 'required|date|after:today',
            'status'        => 'required|in:active,finished,closed',
            'image'         => 'nullable|image|max:2048',
        ]);

        $slug = Str::slug($validated['title']) . '-' . Str::random(5);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('campaigns', 'public');
        }

        Campaign::create([
            'title'         => $validated['title'],
            'slug'          => $slug,
            'description'   => $validated['description'],
            'target_amount' => $validated['target_amount'],
            'current_amount'=> 0,
            'end_date'      => $validated['end_date'],
            'status'        => $validated['status'],
            'image'         => $imagePath,
        ]);

        return redirect()->route('admin.campaigns.index')->with('success', 'Campaign berhasil ditambahkan!');
    }

    public function edit(Campaign $campaign)
    {
        return view('admin.campaigns.edit', compact('campaign'));
    }

    public function update(Request $request, Campaign $campaign)
    {
        $validated = $request->validate([
            'title'         => 'required|string|max:255',
            'description'   => 'required|string',
            'target_amount' => 'required|numeric|min:1',
            'end_date'      => 'required|date',
            'status'        => 'required|in:active,finished,closed',
            'image'         => 'nullable|image|max:2048',
        ]);

        $data = [
            'title'         => $validated['title'],
            'description'   => $validated['description'],
            'target_amount' => $validated['target_amount'],
            'end_date'      => $validated['end_date'],
            'status'        => $validated['status'],
        ];

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('campaigns', 'public');
            $data['image'] = $imagePath;
        }

        $campaign->update($data);

        return redirect()->route('admin.campaigns.index')->with('success', 'Campaign berhasil diperbarui!');
    }

    public function destroy(Campaign $campaign)
    {
        $campaign->delete();
        return redirect()->route('admin.campaigns.index')->with('success', 'Campaign berhasil dihapus!');
    }

    public function show(Campaign $campaign)
    {
        $donations = $campaign->donations()->with('user')->orderBy('created_at', 'desc')->get();
        return view('admin.campaigns.show', compact('campaign', 'donations'));
    }
}
