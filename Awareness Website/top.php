<?php
$phpSelf = htmlspecialchars($_SERVER['PHP_SELF']);
$pathParts = pathinfo($phpSelf);
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <title>Tristin's CS 1080 Rhino Awareness Website</title>

        <meta name="author" content="Tristin Houston">
        <meta name="description" content="I hope for this portfolio to display my progress throughout my Web Design journey.  This website's focus will be on raising awareness for the mistreatment of all species of rhinoceros by the hands of humans">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <link rel="stylesheet" href="css/custom.css?version=<?php print time();?>" 
                type="text/css">
        <link rel="stylesheet" href="css/layout-desktop.css?version=<?php print time();?>" 
                type="text/css">
        <link rel="stylesheet" media="(max-width:820px)" 
            href="css/layout-tablet.css?version=<?php print time();?>" type="text/css">
        <link rel="stylesheet" media="(max-width:430px)" 
            href="css/layout-sumafo.css?version=<?php print time();?>" type="text/css">
    </head>

    <?php
    print '<body class="' . $pathParts['filename'] . '">';

    print '<!----- ########## Start of Body Element ######### ---->';
    
    include 'connect.php';
    include 'header.php';
    include 'nav.php';
    ?>

