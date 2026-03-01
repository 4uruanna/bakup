#!/usr/bin/php
<?php

const VERSION = "1.0.1";

try {
    $phar = new Phar(__DIR__ . '/../release/bakup-' . VERSION . '.phar', Phar::PHAR);
    $phar->buildFromDirectory(__DIR__ . '/../src');
    $phar->setDefaultStub("index.php");
    $phar->setSignatureAlgorithm(Phar::MD5);
    echo "Release successfully built.";
} catch (Exception $e) {
    echo $e->getMessage();
}
