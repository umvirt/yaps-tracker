<?php

/**
 * @package Tracker
 */
// include classes
include "classes/tracker.php";
include "classes/products.php";
include "classes/questions.php";
include "classes/answers.php";
// include config
include "config.php";
// init module
$Yaps->Tracker = new Tracker($Yaps->db);
// add module to modules list
$Yaps->addModule('Tracker', 'tracker', 'Tracker', 'Question and answer system');

/**
 * navigation map for module
 */
function navmap_tracker()
{
    global $Yaps;
    echo "<p>";
    echo "<ul>";
    echo "<li><a href=" . $Yaps->config['site_path'] . "/tracker>Tracker</a>";
    echo "</ul>";
}
