<?php

declare(strict_types=1);

namespace GalacticShrine\Ender\Console\Output;

/** Streams provided by the caller; STDOUT/STDERR are optional for testability. */
final class StreamOutput implements OutputInterface
{
    /** @param resource $Standard @param resource $Error */
    public function __construct(private mixed $Standard, private mixed $Error)
    {
        if (!is_resource($Standard) || !is_resource($Error)) {
            throw new \InvalidArgumentException('StreamOutput expects writable streams.');
        }
    }

    public function Write(string $Text, bool $Error = false): void
    {
        $Written = fwrite($Error ? $this->Error : $this->Standard, $Text);
        if ($Written === false || $Written !== strlen($Text)) {
            throw new \RuntimeException('Could not write to console stream.');
        }
    }

    public function Writeln(string $Text = '', bool $Error = false): void
    {
        // Keep the same LF line endings as BufferedOutput on every platform.
        $this->Write($Text . "\n", $Error);
    }
}
