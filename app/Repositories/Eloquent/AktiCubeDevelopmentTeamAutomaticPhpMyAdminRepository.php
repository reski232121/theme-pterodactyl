<?php

namespace Pterodactyl\Repositories\Eloquent;

use Pterodactyl\Models\AutomaticPhpMyAdmin;
use Pterodactyl\Contracts\Repository\AktiCubeDevelopmentTeamAutomaticPhpMyAdminRepositoryInterface;

class AktiCubeDevelopmentTeamAutomaticPhpMyAdminRepository extends EloquentRepository implements AktiCubeDevelopmentTeamAutomaticPhpMyAdminRepositoryInterface
{
    public function model(): string
    {
        return AutomaticPhpMyAdmin::class;
    }
}
