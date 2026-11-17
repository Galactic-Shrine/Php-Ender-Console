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

/** 
 * Streams provided by the caller; STDOUT/STDERR are optional for testability.
 * 
 * Flux fournis par l'appelant ; STDOUT/STDERR sont facultatifs à des fins de testabilité.
 */
final class StreamOutput implements OutputInterface {

    /** @param resource $Standard @param resource $Error */
    public function __construct(private mixed $Standard, private mixed $Error) {

        if (!is_resource($Standard) || !is_resource($Error)) {

            throw new \InvalidArgumentException('StreamOutput expects writable streams.');
        }
    }

    public function Write(string $Text, bool $Error = false): void {

        $Written = fwrite($Error ? $this->Error : $this->Standard, $Text);

        if ($Written === false || $Written !== strlen($Text)) {

            throw new \RuntimeException('Could not write to console stream.');
        }
    }

    public function Writeln(string $Text = '', bool $Error = false): void {

        // Keep the same LF line endings as BufferedOutput on every platform.
        // Conserver les mêmes fins de ligne LF que BufferedOutput sur toutes les plates-formes.
        $this->Write($Text . "\n", $Error);
    }
}
