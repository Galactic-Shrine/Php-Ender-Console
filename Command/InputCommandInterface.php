<?php

declare(strict_types=1);

namespace GalacticShrine\Ender\Console\Command;

use GalacticShrine\Ender\Console\Input\Input;
use GalacticShrine\Ender\Console\Output\OutputInterface;

/** New structured-input command contract; legacy CommandInterface remains supported. */
interface InputCommandInterface
{
    public function GetName(): string;
    public function GetDescription(): string;
    public function ExecuteInput(Input $Input, OutputInterface $Output): int;
}
