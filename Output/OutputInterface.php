<?php

declare(strict_types=1);

namespace GalacticShrine\Ender\Console\Output;

interface OutputInterface
{
    public function Write(string $Text, bool $Error = false): void;
    public function Writeln(string $Text = '', bool $Error = false): void;
}
