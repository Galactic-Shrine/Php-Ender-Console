<?php

declare(strict_types=1);

namespace GalacticShrine\Ender\Console;

use GalacticShrine\Ender\Console\Command\CommandInterface;
use GalacticShrine\Ender\Console\Output\OutputInterface;
use Throwable;

final class Application
{
    /** @var array<string, CommandInterface> */
    private array $Commands = [];

    public function Add(CommandInterface $Command): void
    {
        $Name = $Command->GetName();
        if (!preg_match('/\A[a-z][a-z0-9_-]*(?::[a-z][a-z0-9_-]*)*\z/D', $Name)) {
            throw new \InvalidArgumentException('Invalid command name.');
        }
        $this->Commands[$Name] = $Command;
    }

    /** @param list<string> $Arguments argv excluding script name. */
    public function Run(array $Arguments, OutputInterface $Output): int
    {
        $Name = array_shift($Arguments);
        if ($Name === null || $Name === 'list' || $Name === '--help') {
            $Output->Writeln('Ender commands:');
            foreach ($this->Commands as $Command) {
                $Output->Writeln('  ' . $Command->GetName() . ' - ' . $Command->GetDescription());
            }
            return 0;
        }
        if (!isset($this->Commands[$Name])) {
            $Output->Writeln('Unknown command: ' . $Name, true);
            return 1;
        }
        try { return $this->Commands[$Name]->Execute($Arguments, $Output); }
        catch (Throwable $Error) {
            // Public errors are intentionally generic; detailed logs belong to the application.
            $Output->Writeln('Command failed.', true);
            return 1;
        }
    }
}
