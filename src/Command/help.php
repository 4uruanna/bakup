<?php

function command_help(): void
{
    echo <<<'HELP'

Usage:

    php bakup.phar <command> --[command option key] [command option value]

Available commands:

    | help                      Show help
    
    | pack                      Compress and split a given directory
    |
    |   Arguments:
    |       --source            Specify the directory to back up
    |       --destination       [optional] — Specify the directory in which to create the backup
    |       --password          [optional] — Protect backup with a password and AES 256 encryption
    
    | restore                   Restore a given backup
    |
    |   Arguments:
    |       --source            Specify the backup directory
    |       --destination       Specify the directory in which to restore the backup
    |       --password          [optional] — Decrypt the backup using a password


HELP;
}
