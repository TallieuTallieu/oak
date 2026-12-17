<?php

namespace Oak\Contracts\Seeding;

/**
 * A project-defined operation that populates initial or demo data.
 *
 * @deprecated Use dry's revision system (tallieutallieu/dry) instead; oak's Migration and Seeding modules will be removed.
 */
interface SeederInterface
{
    /**
     * @return void
     */
    public function seed(): void;
}
