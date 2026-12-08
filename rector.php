<?php

declare(strict_types=1);

/*
 * This file is part of the CleverAge/ProcessBundleDemo package.
 *
 * Copyright (c) Clever-Age
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

use Rector\Config\RectorConfig;
use Rector\ValueObject\PhpVersion;

return RectorConfig::configure()
    ->withPhpVersion(PhpVersion::PHP_83)
    ->withPaths([
        __DIR__.'/src',
        //        __DIR__.'/tests',
    ])
    // The PHP sets of the version required in composer.json
    ->withPhpSets()
    // here we can define, what prepared sets of rules will be applied
    ->withComposerBased(phpunit: true, symfony: true)
    ->withPreparedSets(deadCode: true, codeQuality: true, doctrineCodeQuality: true, symfonyCodeQuality: true)
    ->withAttributesSets(symfony: true, doctrine: true)
;
