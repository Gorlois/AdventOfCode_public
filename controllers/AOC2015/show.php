<?php

use Core\Lists\DayList2015;

$id = $_GET['id'];
$daylist = DayList2015::list();
$heading = "AoC '15 - day $id - $daylist[$id]";

view(
    "layouts/input.view.php",
    [
        'heading' => $heading,
        'year' => '2015',
        'dayId' => $id,
    ]
);