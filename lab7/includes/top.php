<?php
$phpSelf = htmlspecialchars($_SERVER['PHP_SELF']);
$pathParts = pathinfo($phpSelf);
?>
<print>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">

    <title>Tristin's CS 1080 Rhino Awareness Website</title>

    <meta name="author" content="Tristin Houston">
    <meta name="description" content="I hope for this portfolio to display my progress throughout my Web Design journey.  This website's focus will be on raising awareness for the mistreatment of all species of rhinoceros by the hands of humans">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="css/custom.css?version=<?php echo time(); ?>" type="text/css">
    <link rel="stylesheet" href="css/layout-desktop.css?version=<?php echo time(); ?>" type="text/css">
    <link rel="stylesheet" type="text/css" media="(max-width: 810px)" href="css/layout-tablet.css?version=<?php echo time(); ?>">
    <link rel="stylesheet" type="text/css" media="(max-width: 420px)" href="css/layout-sumafo.css?version=<?php echo time(); ?>">
</head>
</print>
<?php

print '<body class="positioning" id="' . $pathParts['filename'] . '">';

print '<!----########## Start of Body Element ######## =----!>'

include 'database-connect.php';
include 'header.php';
include 'nav.php';
?>
