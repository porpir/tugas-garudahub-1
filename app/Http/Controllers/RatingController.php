<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RatingController extends Controller
{
    public function store(Request $request, Project $project): RedirectResponse
    {
        $user = Auth::user();
        abort_if(
            $user?->role !== 'klien' || $project->client_id !== $user->id,
            403,
            'Hanya klien pemilik proyek yang dapat memberi rating.'
        );

        $winner = $project->winnerBid;

        if ($project->status !== 'ditutup' || ! $winner) {
            return redirect()->route('projects.show', $project)
                ->with('err', 'Rating hanya dapat diberikan setelah pemenang dipilih.');
        }

        if ($project->rating()->exists()) {
            return redirect()->route('projects.show', $project)
                ->with('err', 'Proyek ini sudah diberi rating.');
        }

        $validated = $request->validate([
            'score' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $project->rating()->create([
            'client_id' => $user->id,
            'developer_id' => $winner->developer_id,
            'score' => $validated['score'],
            'comment' => isset($validated['comment']) ? trim($validated['comment']) : null,
        ]);

        return redirect()->route('projects.show', $project)->with('ok', 'Rating berhasil disimpan.');
    }
}
