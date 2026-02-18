#!/usr/bin/env php
<?php

declare(strict_types=1);

require_once __DIR__ . "/Service/CliService.php";

require_once __DIR__ . "/Command/index.php";

$command = CliService::getParameterByIndex(1);

switch (strtolower($command)) {
    case "pack":
        command_pack();
        break;

    case "restore":
        command_restore();
        break;

    case "help":
        command_help();
        break;

    default:
        die("Command not found '" . ($command ?? " ") . "'");
}
