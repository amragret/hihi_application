<?php

const DEFAULT_LANGUAGE = 'fr';


const LANGUAGES = ['fr', 'en'];


$language = DEFAULT_LANGUAGE;


if (isset($_COOKIE['language']) && in_array($_COOKIE['language'], LANGUAGES)) {
    $language = $_COOKIE['language'];
}


$t = require __DIR__ . '/' . $language . '.php';
