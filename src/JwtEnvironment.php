<?php

namespace Ntfrnk\LaravelJwtApiLogin;

use Dotenv\Dotenv;
use RuntimeException;

final class JwtEnvironment
{
    public function writeTo(string $path): void
    {
        $file = @fopen($path, 'c+b');

        if ($file === false) {
            throw new RuntimeException("Cannot open the environment file for writing: {$path}");
        }

        try {
            if (! flock($file, LOCK_EX)) {
                throw new RuntimeException("Cannot lock the environment file: {$path}");
            }

            $contents = stream_get_contents($file);

            if ($contents === false) {
                throw new RuntimeException("Cannot read the environment file: {$path}");
            }

            $variables = Dotenv::parse($contents);
            $lines = [];

            if (! array_key_exists('JWT_KEY', $variables)) {
                $lines[] = 'JWT_KEY='.bin2hex(random_bytes(32));
            }

            if (! array_key_exists('JWT_ENCODE', $variables)) {
                $lines[] = 'JWT_ENCODE=HS256';
            }

            if ($lines === []) {
                return;
            }

            $newline = str_contains($contents, "\r\n") ? "\r\n" : "\n";
            $prefix = match (true) {
                $contents === '', preg_match('/\r?\n[ \t]*\r?\n\z/', $contents) === 1 => '',
                str_ends_with($contents, "\n") => $newline,
                default => $newline.$newline,
            };
            $append = $prefix.implode($newline, $lines).$newline;

            if (@fwrite($file, $append) !== strlen($append) || ! @fflush($file)) {
                ftruncate($file, strlen($contents));
                throw new RuntimeException("Cannot save the JWT settings to the environment file: {$path}");
            }
        } finally {
            fclose($file);
        }
    }
}
