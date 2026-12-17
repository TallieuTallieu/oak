<?php

namespace Oak\Contracts\Migration;

/**
 * @deprecated Use dry's revision system (tallieutallieu/dry) instead; oak's Migration and Seeding modules will be removed.
 */
interface RevisionInterface
{
    /**
     * @return void
     */
    public function up();

    /**
     * @return void
     */
    public function down();

    public function describeUp(): string;
    public function describeDown(): string;
}
