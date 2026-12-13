<?php declare(strict_types=1);
/*
 * This file is part of Ender\Console.
 *
 * Copyright (c) Galactic-Shrine <support@galactic-shrine.com> and Contributors
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */
namespace GalacticShrine\Ender\Console;

use GalacticShrine\Ender\Console\Command\CommandInterface;
use GalacticShrine\Ender\Console\Command\InputCommandInterface;
use GalacticShrine\Ender\Console\Input\Input;
use GalacticShrine\Ender\Console\Output\OutputInterface;
use GalacticShrine\Translation\Contracts\TranslatorInterface;
use GalacticShrine\Translation\Contracts\ExceptionMessages;
use GalacticShrine\Translation\Contracts\TranslatableMessage;
use Throwable;

final class Application {

    /** @var array<string, CommandInterface|InputCommandInterface> */
    private array $Commands = [];

    public function __construct(private readonly ?\Closure $ErrorLogger = null, private readonly ?TranslatorInterface $Translator = null, 
    private readonly string $Locale = 'en',) {

    }

    public function Add(CommandInterface|InputCommandInterface $Command): void {

        $Name = $Command->GetName();

        if (!preg_match('/\A[a-z][a-z0-9_-]*(?::[a-z][a-z0-9_-]*)*\z/D', $Name)) {

            throw ExceptionMessages::Attach(
                new \InvalidArgumentException('Invalid command name.'),
                'ender.console.command_name_invalid',
            );
        }

        if (isset($this->Commands[$Name])) {
            throw ExceptionMessages::Attach(
                new \InvalidArgumentException('Duplicate command: ' . $Name),
                'ender.console.command_duplicate',
            );
        }

        $this->Commands[$Name] = $Command;
    }

    /** @param list<string> $Arguments argv excluding script name. */
    public function Run(array $Arguments, OutputInterface $Output): int {

        $Name = array_shift($Arguments);

        if ($Name === null || $Name === 'list' || $Name === '--help' || $Name === 'help' && $Arguments === []) {

            $Output->Writeln($this->Text('ender.console.commands', 'Ender commands:'));
            ksort($this->Commands);

            foreach ($this->Commands as $Command) {

                $Output->Writeln('  ' . $Command->GetName() . ' - ' . $Command->GetDescription());
            }

            return 0;
        }

        $HelpRequested = $Name === 'help';
        if ($HelpRequested) {

            $Name = array_shift($Arguments);
        }
        if (!isset($this->Commands[$Name])) {

            $Output->Writeln($this->Text(
                Key: 'ender.console.unknown_command', 
                Fallback: 'Unknown command: {name}', 
                Parameters: ['name' => $Name ?? '(none)']), 
                Error: true
            );
            
            return 1;
        }

        $Command = $this->Commands[$Name];

        if ($HelpRequested || in_array('--help', $Arguments, true) || in_array('-h', $Arguments, true)) {

            $Output->Writeln($Command->GetName() . ' - ' . $Command->GetDescription());

            return 0;
        }

        try {

            if ($Command instanceof InputCommandInterface) {

                return $Command->ExecuteInput(Input::Parse($Arguments), $Output);
            }

            return $Command->Execute($Arguments, $Output);

        } catch (Throwable $Error) {

            if ($this->ErrorLogger !== null) {

                ($this->ErrorLogger)($Error);
            }

            $Message = ExceptionMessages::Find($Error)
                ?? new TranslatableMessage('ender.console.command_failed', [], 'Command failed.', 'console');
            $Text = ExceptionMessages::Render($Message, $this->Translator, $this->Locale);
            $Output->Writeln($Text, true);
            
            return 1;
        }
    }

    /** @param array<string,string> $Parameters */
    private function Text(string $Key, string $Fallback, array $Parameters = []): string {
        
        return (new TranslatableMessage($Key, $Parameters, $Fallback, 'console'))
            ->Render($this->Translator, $this->Locale);
    }
}
