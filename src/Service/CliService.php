<?php

declare(strict_types=1);

class CliService
{
    public static function getParameterByIndex(int $index): ?string
    {
        global $argc;
        global $argv;
        $output = null;

        if ($argc > $index) {
            $output = $argv[$index];
        }

        return $output;
    }

    public static function getParameter(string $name, bool $optional = true): ?string
    {
        global $argv;

        for ($i = 0, $c = count($argv) ; $i < $c ; $i++) {
            if ($argv[$i] === $name) {
                if (isset($argv[$i + 1])) {
                    return $argv[$i + 1];
                } else {
                    break;
                }
            }
        }

        if ($optional === false) {
            die("Missing required parameter $name");
        }

        return null;
    }

    public static function clear(): void
    {
        if (strtolower(substr(PHP_OS, 0, 3)) === 'win') {
            system("cls");
        } else {
            system("clear");
        }
    }
}
