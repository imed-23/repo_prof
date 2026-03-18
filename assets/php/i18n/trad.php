<?php

$lang = substr($_SERVER['HTTP_ACCEPT_LANGUAGE'], 0, 2);

if ($lang === 'en') {
    require_once 'en.php';
} else {
    $lang = 'fr';
    require_once 'fr.php';
}