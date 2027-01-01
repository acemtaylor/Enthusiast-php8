<?php
// This file is included by the other pages and shows nothing when opened directly
if (basename($_SERVER['SCRIPT_FILENAME']) === 'header.php') {
    die();
}

// Path to the Enthusiast admin folder (must end with a slash)
if (!defined('ENTH_PATH')) {
    define('ENTH_PATH', __DIR__ . '/enthusiast/admin/');
}

if (!is_file(ENTH_PATH . 'config.php')) {
    die('Enthusiast is not set up yet: rename enthusiast/admin/config.sample.php to config.php and fill in your database details.');
}
include ENTH_PATH . 'config.php';
require_once ENTH_PATH . 'mod_settings.php';

try {
    $site_title = get_setting('collective_title', false);
} catch (PDOException $e) {
    die('Enthusiast is not installed yet: open enthusiast/admin/install.php in your browser.');
}

// Calculates the numbers used in the sidebar and on the index page; shows nothing itself
include ENTH_PATH . 'show_collective_stats.php';

// Web address of the folder with images of joined listings
$site_joined_images = str_replace(get_setting('root_path_absolute'), get_setting('root_path_web'),
    get_setting('joined_images_dir'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $site_title ?></title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
<div id="container">
    <div id="header">
        <h1><?= $site_title ?></h1>
        <div id="nav">
            <a href="index.php">Home</a>
            <a href="owned.php">Owned</a>
            <a href="upcoming.php">Upcoming</a>
            <a href="joined.php">Joined</a>
            <a href="affiliates.php">Affiliates</a>
        </div>
    </div>

    <div id="content">
