<?php

// Adresse complète du dossier public du site, par exemple
// http://localhost:8080/HiHi_project/public  ou  https://hihi-app.wheelandeat.ch
function siteUrl(): string {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $folder = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

    return $protocol . '://' . $_SERVER['HTTP_HOST'] . $folder;
}
