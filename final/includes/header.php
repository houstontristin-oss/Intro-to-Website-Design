<?php

$currDate = date_create();
$dayNum = date_format($currDate, "w");
if ($dayNum >= 1 && $dayNum <= 5) {
    $status = "Have a good week!";
} else {
    $status = "Have a good weekend!";
}
?>

<header>
    <h1><strong><span>Where did the Rhinos go?</span></strong> </h1>
    <h2>Aiming to raise awareness about how badly humans have treated such a mighty species</h2>
    <h3><?php echo $status; ?></h3>
</header>