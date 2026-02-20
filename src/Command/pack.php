<?php

declare(strict_types=1);

require_once __DIR__ . "/../Service/CliService.php";

function command_pack_get_parameters(): array
{
    $source = CliService::getParameter("--source", false);

    $destination = CliService::getParameter("--destination");

    $password = CliService::getParameter("--password");

    if (file_exists($source) === false) {
        die("Source \"$source\" could not be found.");
    } elseif (is_dir($source) === false) {
        die("Source \"$source\" is not a directory.");
    }

    $source = realpath($source);

    if ($destination !== null) {
        if (file_exists($destination) === false) {
            die("Destination \"$destination\" could not be found.");
        } elseif (is_dir($destination) === false) {
            die("Destination \"$destination\" is not a directory.");
        }

        $destination = realpath($destination);
    } else {
        $destination = dirname($source);
    }

    if ($password !== null && strlen($password) === 0) {
        die("Password cannot be empty.");
    }

    return [ $source, $destination, $password ];
}

function command_pack_get_tree(string $directory, array &$tree = []): array
{
    $items = scandir($directory);

    foreach ($items as $item) {
        $abs = $directory . DIRECTORY_SEPARATOR . $item;

        if ($item === "." || $item === ".." || is_link($abs)) {
            continue;
        }

        $tree[] = $abs;

        is_dir($abs) && command_pack_get_tree($abs, $tree);
    }

    return $tree;
}

function command_pack_archive(string $source, ?string $password): string
{
    $zip_archive = new ZipArchive();

    $zip_archive_path = dirname($source) . DIRECTORY_SEPARATOR . basename($source) . ".zip";

    file_exists($zip_archive_path) && unlink($zip_archive_path);

    $tree = command_pack_get_tree($source);

    count($tree) === 0 && die("Cannot bakup empty directory");

    $created = $zip_archive->open($zip_archive_path, ZipArchive::CREATE);

    $created === false && die("Cannot create \"$zip_archive_path\"");

    foreach ($tree as $item) {
        echo $item . PHP_EOL;
        $relative_path = str_replace($source, '', $item);

        if (is_dir($item)) {
            $zip_archive->addEmptyDir($relative_path);
        } else {
            $zip_archive->addFile($item, $relative_path);
        }
    }

    if ($password !== null) {
        for ($i = 0, $c = $zip_archive->numFiles ; $i < $c ; $i++) {
            $zip_archive->setEncryptionIndex($i, ZipArchive::EM_AES_256, $password);
        }
    }

    echo "Compressing archive..." . PHP_EOL;

    $zip_archive->close();

    return $zip_archive_path;
}

function command_pack_export(string $archive_path, string $destination): void
{
    $mb = pow(1024, 2);

    $part_size = 32; // In MB

    $part_size_mb = $part_size * $mb;

    $c = ceil((filesize($archive_path) / $mb) / $part_size);

    $stream_archive = fopen($archive_path, "r");

    $now = new DateTime();

    $prefix = $now->format("YmdHis");

    $destination = $destination . DIRECTORY_SEPARATOR . $prefix;

    mkdir($destination);

    for ($i = 0 ; $i < $c ; $i++) {
        echo ($i + 1) . "/$c" . PHP_EOL;

        $part_path = $destination . DIRECTORY_SEPARATOR . $prefix . "_" . $i;

        $stream_destination = fopen($part_path, "w");

        fwrite($stream_destination, fread($stream_archive, $part_size_mb));

        fclose($stream_destination);
    }

    fclose($stream_archive);
}

function command_pack(): void
{
    [ $source, $destination, $password ] = command_pack_get_parameters();

    $zip_archive_path = command_pack_archive($source, $password);

    command_pack_export($zip_archive_path, $destination);

    unlink($zip_archive_path);
}
