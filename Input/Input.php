<?php declare(strict_types=1);
/*
 * This file is part of Ender\Console.
 *
 * Copyright (c) Galactic-Shrine <support@galactic-shrine.com> and Contributors
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */
namespace GalacticShrine\Ender\Console\Input;

use GalacticShrine\Translation\Contracts\ExceptionMessages;

/** 
 * Minimal CLI parser: options, short flags, positional args and -- delimiter.
 * 
 * Analyseur CLI minimal : options, indicateurs courts, arguments positionnels et délimiteur --.
 */
final readonly class Input {

    /** @param list<string> $Arguments @param array<string,string|bool> $Options */
    public function __construct(public array $Arguments, public array $Options) {

    }

    /** @param list<string> $Tokens */
    public static function Parse(array $Tokens): self {

        $Arguments = [];
        $Options = [];
        $Literal = false;

        foreach ($Tokens as $Index => $Token) {

            if (!$Literal && $Token === '--') {

                $Literal = true; continue;
            }
            if (!$Literal && str_starts_with($Token, '--') && strlen($Token) > 2) {

                $Spec = substr($Token, 2);
                [$Name, $Value] = array_pad(explode('=', $Spec, 2), 2, true);

                if (!preg_match('/\A[a-zA-Z][a-zA-Z0-9-]*\z/D', $Name)) {

                    throw ExceptionMessages::Attach(
                        new \InvalidArgumentException('Invalid console option.'),
                        'ender.console.option_invalid',
                    );
                }

                $Options[$Name] = $Value;
            } elseif (!$Literal && preg_match('/\A-[a-zA-Z]+\z/D', $Token)) {

                foreach (str_split(substr($Token, 1)) as $Name) { $Options[$Name] = true; }
            } else { 

                $Arguments[] = $Token; 
            }
        }

        return new self($Arguments, $Options);
    }

    public function Argument(int $Index, ?string $Default = null): ?string {

        return $this->Arguments[$Index] ?? $Default;
    }

    public function Option(string $Name, string|bool|null $Default = null): string|bool|null {

        return $this->Options[$Name] ?? $Default;
    }

    public function HasOption(string $Name): bool {

        return array_key_exists($Name, $this->Options);
    }
}
