<?php

namespace Pterodactyl\Services\AktiCubeDevelopmentTeam;

use Pterodactyl\Contracts\Repository\AktiCubeDevelopmentTeamAutomaticPhpMyAdminRepositoryInterface;

class AutomaticPhpMyAdminCreationService
{
    /**
     * @var AktiCubeDevelopmentTeamAutomaticPhpMyAdminRepositoryInterface
     */
    protected $repository;

    /**
     * AutomaticPhpMyAdminCreationService constructor.
     */
    public function __construct(AktiCubeDevelopmentTeamAutomaticPhpMyAdminRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Create a new phpMyAdmin installation on the panel.
     *
     * @return \Pterodactyl\Models\AutomaticPhpMyAdmin
     *
     * @throws \Pterodactyl\Exceptions\Model\DataValidationException
     */
    public function handle(array $data)
    {
        return $this->repository->create($data, true, true);
    }
}
