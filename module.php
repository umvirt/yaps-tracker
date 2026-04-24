<?php

include "classes/tracker.php";
include "classes/products.php";
include "classes/questions.php";
include "classes/answers.php";

include "config.php";
//$Yaps->Ulfs=new Ulfs(new db_connection($deadline_db_config));
$Yaps->Tracker = new Tracker($Yaps->db);
$Yaps->addModule('Tracker', 'tracker', 'Tracker', 'Question and answer system');



function navmap_tracker()
{
    global $Yaps;
    echo "<p>";
    echo "<ul>";
    echo "<li><a href=" . $Yaps->config['site_path'] . "/tracker>Tracker</a>";
    /*
    echo "<ul>";
    echo "<li><a href=".$Yaps->config['site_path']."/deadline/rchart>RChart</a>";
    if($Yaps->user->is_logined()){
    echo "<li><a href=".$Yaps->config['site_path']."/deadline/dates>Dates</a>";
    echo "<ul>";
    echo "<li><a href=".$Yaps->config['site_path']."/deadline/dates/newdate>New date</a>";
    echo "</ul>";
    }

    echo "</ul>";
    */
    echo "</ul>";
}
