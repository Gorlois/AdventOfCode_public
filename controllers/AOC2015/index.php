<?php

use Core\Lists\DayList2015;

$days = DayList2015::list();
view(
    "layouts/index.view.php",
    [
        'heading' => 'Georg AoC - 2015 index',
        'base_href' => 'year/2015/',
        'index_title' => 'AoC 2015 Days',
        'index_base' => 'day?id=',
        'index' => $days,
    ]
);