<?php

declare(strict_types=1);

require_once __DIR__ . "/../Service/CliService.php";

function command_restore_get_parameters(): array
{
    $source = CliService::getParameter("--source", false);
    $source = realpath($source);

    $destination = CliService::getParameter("--destination", false);
    $destination = realpath($destination);

    $password = CliService::getParameter("--password");

    if (file_exists($source) === false) {
        die("Source \"$source\" could not be found.");
    } elseif (is_dir($source) === false) {
        die("Source \"$source\" is not a directory.");
    }

    if (file_exists($destination) === false) {
        die("Destination \"$destination\" could not be found.");
    } elseif (is_dir($destination) === false) {
        die("Destination \"$destination\" is not a directory.");
    }
    
    if ($password !== null && strlen($password) === 0) {
        die("Password cannot be empty.");
    }

    return [ $source, $destination, $password ];
}

function command_restore_pack_archive(string $source, string $destination): string
{
    $files = array_filter(scandir($source), function ($item) use ($source) {
        $item_path = $source . DIRECTORY_SEPARATOR . $item;
        return $item !== '.' && $item !== '..' && is_file($item_path);
    });

    if (count($files) === 0) {
        die("Cannot restore empty directory");
    }

    uasort($files, fn($a, $b) => (int) explode('_', $a)[1] <=> (int) explode('_', $b)[1]);

    $destination_archive = $destination . DIRECTORY_SEPARATOR . "tmp.zip";

    if (file_exists($destination_archive)) {
        unlink($destination_archive);
    }

    $resource = fopen($destination_archive, "x");

    foreach ($files as $file) {
        fputs($resource, file_get_contents($source . DIRECTORY_SEPARATOR . $file));
    }

    fclose($resource);

    return $destination_archive;
}

function command_restore(): void
{
    [ $source, $destination, $password ] = command_restore_get_parameters();

    $zip_archive_path = command_restore_pack_archive($source, $destination);

    $zip_archive = new ZipArchive();

    $opened = $zip_archive->open($zip_archive_path, ZipArchive::RDONLY);

    if ($opened) {
        if ($password === null ||  $zip_archive->setPassword($password)) {
            if ($zip_archive->extractTo($destination) === false) {
                echo "Failed to extract zip archive to {$zip_archive_path}";
            }
        }
    }

    $zip_archive->close();
    unlink($zip_archive_path);
}
