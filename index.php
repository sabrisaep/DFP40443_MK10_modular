<?php
session_start();

$menu = $_GET['menu'] ?? 'utama';

include "includes/header.php";
include "includes/navbar.php";

switch ($menu) 
{

    case 'utama':
        include "pages/utama.php";
        break;

    case 'tempah':
        include "pages/tempah.php";
        break;

    case 'invois':
        include "pages/invois.php";
        break;

    default:
        include "pages/notfound.php";
        break;
}

include "includes/footer.php";
?>