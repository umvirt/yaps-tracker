<?php

/**
 * @package Tracker
 */

namespace Yaps\Controllers\trackerNamespace;

/**
 * debug controller
 */
class debugController extends \Yaps\YapsController
{
    /**
     * default action
     */
    public function defaultAct() {}
    /**
     * backup xml action
     */
    public function backupxmlRawAct()
    {
        echo($this->yaps->Deadline->backupxml());
    }

}
