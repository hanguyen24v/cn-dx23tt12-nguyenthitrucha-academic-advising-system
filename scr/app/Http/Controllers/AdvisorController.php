<?php

namespace App\Http\Controllers;

use App\Models\AdvisorAvailability;
use App\Models\AdvisorProfile;
use App\Models\AdvisingTopic;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdvisorController extends Controller
{
    public function index(Request $request): View
    {
        $query = AdvisorProfile::with(['user', 'topics'])->where('is_active', true);

        if ($search = trim((string) $request->input('q'))) {
            $query->whereHas('user', fn ($q) => $q->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%"));
        }

        if ($topicId = $request->integer('topic')) {
            $query->whereHas('topics', fn ($q) => $q->where('advising_topics.id', $topicId));
        }

        $advisors = $query->orderBy('id')->paginate(9)->withQueryString();
        $topics = AdvisingTopic::where('is_active', true)->orderBy('name')->get();

        return view('advisors.index', compact('advisors', 'topics'));
    }

    public function show(Request $request, AdvisorProfile $advisor): View
    {
        $advisor->load(['user', 'topics']);

        $availabilities = $advisor->availabilities()
            ->where('is_active', true)
            ->where('available_date', '>=', now()->toDateString())
            ->orderBy('available_date')
            ->orderBy('start_time')
            ->with(['appointments' => fn ($q) => $q->whereIn('status', ['pending', 'approved'])])
            ->get();

        $selectedAvailability = $request->integer('availability');

        return view('advisors.show', compact('advisor', 'availabilities', 'selectedAvailability'));
    }
}
