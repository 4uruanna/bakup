# BAKUP

__VERSION: 1.0.0__

## Usage

    php bakup.phar <command> --[command option key] [command option value]

## Available commands

### help

_Show help._

### pack

_Compress and split a given directory._

|        Argument | Require | Description                                            |
|----------------:|:-------:|:-------------------------------------------------------|
|      `--source` |   Yes   | Specify the directory to back up                       |
| `--destination` |   No    | Specify the directory in which to create the backup    |
|    `--password` |   No    | Protect backup with a password and AES 256 encryption  |

### restore

_Restore a given backup._

|        Argument | Require | Description                                          |
|----------------:|:-------:|:-----------------------------------------------------|
|      `--source` |   Yes   | Specify the backup directory                         |
| `--destination` |   Yes   | Specify the directory in which to restore the backup |
|    `--password` |   No    | Decrypt the backup using a password                  |
