<?php

namespace Oak\Seeding\Exception;

use RuntimeException;

/**
 * The requested seeder has not been registered.
 *
 * @deprecated Use dry's revision system (tallieutallieu/dry) instead; oak's Migration and Seeding modules will be removed.
 */
class UnknownSeederException extends RuntimeException {}
