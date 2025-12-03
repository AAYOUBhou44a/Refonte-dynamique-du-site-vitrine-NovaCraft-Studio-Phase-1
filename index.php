<?php
$page = $_GET['page'] ?? 'home';

$validesPages = ['home', 'services', 'contact', 'about'];

if(in_array($page, $validesPages)){
    $pageName = __DIR__ . "/pages/$page.php";
}else{
    $pageName = __DIR__ . "/pages/404.php";
}

include 'templates/layout.php';

?>