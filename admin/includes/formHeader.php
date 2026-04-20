<?php
if(!isset($_SESSION['id']) && !isset($_SESSION['admin'])){
    header('location: ' . '../login.php');

    exit();
}

$settings = selectOne('settings', ['id' => 1]);



?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= $settings['title']; ?></title>

	<link rel="icon" type="image/x-icon" href="./uploads/<?= $settings['image'] ?>" />


    <!--link to css-->
    <link rel="stylesheet" href="./assets/css/style.css" />

    <!--material icons-->
    <script src="https://kit.fontawesome.com/c003743f81.js" crossorigin="anonymous"></script>

    <script src="https://cdn.tiny.cloud/1/bljpfpf9cqn5n345dcb3hu72thrcvbk2rlb47t2xqmuwanr1/tinymce/6/tinymce.min.js"
        referrerpolicy="origin"></script>
</head>

<body>
    