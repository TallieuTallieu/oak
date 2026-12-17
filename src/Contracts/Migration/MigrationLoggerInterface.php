<?php

namespace Oak\Contracts\Migration;

/**
 * @deprecated Use dry's revision system (tallieutallieu/dry) instead; oak's Migration and Seeding modules will be removed.
 */
interface MigrationLoggerInterface
{
    /**
     * @param RevisionInterface $revision
     * @return void
     */
    public function logUpdate(RevisionInterface $revision);

    /**
     * @param RevisionInterface $revision
     * @return void
     */
    public function logDowndate(RevisionInterface $revision);
}
