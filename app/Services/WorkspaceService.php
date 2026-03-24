<?php
namespace App\Services;

use App\Models\workspaces;
use Illuminate\Support\Facades\DB;

class WorkspaceService
{
    public function create(array $data, int $ownerId): workspaces
{
    return DB::transaction(function () use ($data, $ownerId) {

        $workspace = workspaces::create([
            'name' => $data['name'],
            'owner_id' => $ownerId,
        ]);

        // Hindari duplicate pivot + lebih aman
        $workspace->users()->syncWithoutDetaching([
            $ownerId => ['role' => 'admin']
        ]);

        return $workspace;
    });
}

    public function inviteMember(workspaces $workspace, int $userId): void
    {
        $workspace->users()->syncWithoutDetaching([$userId => ['role' => 'member']]);
    }
}