<?php declare(strict_types=1);
/*
 * This file is part of Ender\Console.
 *
 * Copyright (c) Galactic-Shrine <support@galactic-shrine.com> and Contributors
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 *
 */
namespace GalacticShrine\Ender\Console\Command;

use GalacticShrine\Ender\Console\Output\OutputInterface;

interface CommandInterface {

    public function GetName(): string;

    public function GetDescription(): string;

    /** @param list<string> $Arguments */
    public function Execute(array $Arguments, OutputInterface $Output): int;
}
