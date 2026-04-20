

<?php

if(!isset($_SESSION['id']) && !isset($_SESSION['admin'])){
    header('location: ' . './login');

    exit();
}

$settings = selectOne('settings', ['id' => 1]);



?>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $settings['title'] ?></title>

    <link rel="icon" type="image/x-icon" href="./admin/uploads/<?= $settings['image'] ?>">

    <!--link to css-->
    <link rel="stylesheet" href="./admin/assets/css/style.css">

    <!--material icons-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons+Sharp" />
</head>

<body>

    <!-- <div class="theme-form">
        <div>
            <a href="./" class="btn">Home</a>
        </div>
        <div class="theme-toggler margin-top">
            <span class="material-icons-sharp active">light_mode</span>
            <span class="material-icons-sharp">dark_mode</span>
        </div>
    </div> -->