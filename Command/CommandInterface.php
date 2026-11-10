<?php

declare(strict_types=1);

namespace GalacticShrine\Ender\Console\Command;

use GalacticShrine\Ender\Console\Output\OutputInterface;

interface CommandInterface
{
    public function GetName(): string;
    public function GetDescription(): string;
    /** @param list<string> $Arguments */
    public function Execute(array $Arguments, OutputInterface $Output): int;
}
