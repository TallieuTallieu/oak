<?php

namespace Oak\Migration\Console;

use Oak\Console\Command\Command;
use Oak\Console\Command\Signature;

/**
 * @deprecated Use dry's revision system (tallieutallieu/dry) instead; oak's Migration and Seeding modules will be removed.
 */
class MigrationCommand extends Command
{
    protected function createSignature(Signature $signature): Signature
    {
        return $signature
            ->setName('migration')
            ->addSubCommand(ListCommand::class)
            ->addSubCommand(MigrateCommand::class)
            ->addSubCommand(ResetCommand::class)
            ->addSubCommand(ResetCountersCommand::class)
            ->addSubCommand(DowndateCommand::class)
            ->addSubCommand(UpdateCommand::class);
    }
}
