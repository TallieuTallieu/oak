<?php

use Oak\Container\Container;
use Oak\Contracts\Migration\MigrationLoggerInterface;
use Oak\Contracts\Migration\RevisionInterface;
use Oak\Contracts\Migration\VersionStorageInterface;
use Oak\Migration\Migrator;

class MigratorTestRevision implements RevisionInterface
{
    public static int $constructions = 0;

    public function __construct()
    {
        self::$constructions++;
    }

    public function up(): void {}

    public function down(): void {}

    public function describeUp(): string
    {
        return 'Up';
    }

    public function describeDown(): string
    {
        return 'Down';
    }
}

function migratorTestMigrator(): Migrator
{
    return new Migrator(
        'package',
        new class implements VersionStorageInterface {
            public function get(Migrator $migrator): int
            {
                return 0;
            }

            public function store(Migrator $migrator, int $version): void {}
        },
        new class implements MigrationLoggerInterface {
            public function logUpdate(RevisionInterface $revision): void {}

            public function logDowndate(RevisionInterface $revision): void {}
        },
        new Container(),
    );
}

test('a new migrator has no revisions', function () {
    expect(migratorTestMigrator()->getRevisions())->toBe([]);
});

test('getRevisions returns added revisions in order', function () {
    $migrator = migratorTestMigrator();
    $first = new MigratorTestRevision();
    $second = new MigratorTestRevision();
    $migrator->addRevision($first);
    $migrator->addRevision($second);

    expect($migrator->getRevisions())->toBe([$first, $second]);
});

test(
    'getRevisions returns set revisions as given, without resolving class names',
    function () {
        $migrator = migratorTestMigrator();
        $instance = new MigratorTestRevision();
        $constructions = MigratorTestRevision::$constructions;
        $migrator->setRevisions([MigratorTestRevision::class, $instance]);

        expect($migrator->getRevisions())->toBe([
            MigratorTestRevision::class,
            $instance,
        ]);
        expect(MigratorTestRevision::$constructions)->toBe($constructions);
    },
);
