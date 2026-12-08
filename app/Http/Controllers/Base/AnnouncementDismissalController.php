<?php

namespace Pterodactyl\Http\Controllers\Base;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Pterodactyl\Models\Announcement;
use Pterodactyl\Http\Controllers\Controller;
use Pterodactyl\Models\AnnouncementDismissal;

class AnnouncementDismissalController extends Controller
{
    /**
     * Remember that this user closed the announcement. Sending the request
     * twice is harmless because the pair is unique.
     */
    public function store(Request $request, Announcement $announcement): JsonResponse
    {
        AnnouncementDismissal::query()->firstOrCreate([
            'announcement_id' => $announcement->id,
            'user_id' => $request->user()->id,
        ]);

        return new JsonResponse([], 204);
    }
}
