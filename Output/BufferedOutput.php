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
 * A testable output sink; production CLI can stream its content to stdout.
 * 
 * Un puits de sortie testable ; la CLI de production peut diffuser son contenu vers stdout.
 */
final class BufferedOutput implements OutputInterface {

    private string $StandardOutput = '';

    private string $ErrorOutput = '';

    public function Write(string $Text, bool $Error = false): void {

        if ($Error) {

            $this->ErrorOutput .= $Text;
        } else {
            
            $this->StandardOutput .= $Text;
        }
    }

    public function Writeln(string $Text = '', bool $Error = false): void {

        $this->Write($Text . "\n", $Error);
    }

    public function GetStdout(): string {

        return $this->StandardOutput;
    }

    public function GetStderr(): string {
        
        return $this->ErrorOutput;
    }
}
