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
namespace GalacticShrine\Ender\Console\Output;

interface OutputInterface {

    public function Write(string $Text, bool $Error = false): void;
    
    public function Writeln(string $Text = '', bool $Error = false): void;
}
