<?php

declare(strict_types=1);

/**
 * This file is part of simplysmart/board.
 *
 * Copyright (c) 2026 Marcin Ulezalka <marcin.ulezalka@simplysmart.pl>
 *
 * Licensed under the Simplysmart Restricted Source License 1.0.
 * See the LICENSE file distributed with this source code.
 */

namespace Simplysmart\Board\Tests\Integration\Support;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Simplysmart\Board\Enums\Icon;
use Simplysmart\Board\Support\BoardIcons;

/**
 * Lokalny wycinek zestawu Fluent (resources/icons/fluent.json) ma każdą ikonę z Enums\Icon — brakująca ikona
 * zniknęłaby z interfejsu bez błędu.
 */
class BoardIconsTest extends TestCase
{
    /**
     * @return iterable<string, array{Icon}>
     */
    public static function icons(): iterable
    {
        foreach (Icon::cases() as $icon) {
            yield $icon->name => [$icon];
        }
    }

    #[DataProvider('icons')]
    public function test_every_interface_icon_is_in_the_local_fluent_subset(Icon $icon): void
    {
        $this->assertStringStartsWith('<svg', BoardIcons::svg($icon));
    }
}
