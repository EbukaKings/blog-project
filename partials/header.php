<?php

require 'config/database.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP & MySQL Application with admin Pannel</title>
    <!-- CUSTOM STYLESHEET -->
    <link rel="stylesheet" href="./css/styles.css">
    <!-- ICONS  CDN-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />

     <!-- Google Fonts (MONTSERAT)-->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>
<body>
    <nav>
        <div class="container nav__container">
            <a href="index.html" class="nav__logo">
                Kings
            </a>
            <ul class="nav__items">
                <li>
                    <a href="<?= ROOT_URL ?>blog.php">Blog</a>
                </li>
                <li>
                    <a href="<?= ROOT_URL ?>posts.php">Post</a>
                </li>
                <li>
                    <a href="<?= ROOT_URL ?>about.php">About</a>
                </li>
                <li>
                    <a href="<?= ROOT_URL ?>services.php">Services</a>
                </li>
                <li>
                    <a href="<?= ROOT_URL ?>contact.php">Contact</a>
                </li>
                <li>
                    <a href="<?= ROOT_URL ?>signin.php">Signin</a>
                </li>
                <li class="nav__profile">
                    <div class="avater">
                         <img src="./images/IMG-20240617-WA0047.jpg" alt="cheeck path">
                    </div>
                    <ul>
                        <li><a href="<?= ROOT_URL ?>admin/dashboard.php">Dashboard</a></li>
                        <li><a href="<?= ROOT_URL ?>logout.php">Logout</a></li>
                    </ul>
                </li> 

            </ul>
            <button id="open__nav-btn">
                 <i class="fas fa-bars"></i>
                
                
            </button>
            <button id="close__nav-btn">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </nav>
    <!-- ==================   END OF NAVBAR   ======================-->


    
