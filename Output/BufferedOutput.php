<?php

declare(strict_types=1);

namespace GalacticShrine\Ender\Console\Output;

/** A testable output sink; production CLI can stream its content to stdout. */
final class BufferedOutput implements OutputInterface
{
    private string $StandardOutput = '';
    private string $ErrorOutput = '';

    public function Write(string $Text, bool $Error = false): void
    {
        if ($Error) { $this->ErrorOutput .= $Text; }
        else { $this->StandardOutput .= $Text; }
    }

    public function Writeln(string $Text = '', bool $Error = false): void
    {
        $this->Write($Text . "\n", $Error);
    }

    public function GetStdout(): string { return $this->StandardOutput; }
    public function GetStderr(): string { return $this->ErrorOutput; }
}
