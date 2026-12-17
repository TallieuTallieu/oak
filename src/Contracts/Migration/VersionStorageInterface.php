<?php

namespace Oak\Contracts\Migration;

use Oak\Migration\Migrator;

/**
 * @deprecated Use dry's revision system (tallieutallieu/dry) instead; oak's Migration and Seeding modules will be removed.
 */
interface VersionStorageInterface
{
    public function get(Migrator $migrator): int;

    /**
     * @param Migrator $migrator
     * @param int $version
     * @return void
     */
    public function store(Migrator $migrator, int $version);
}
