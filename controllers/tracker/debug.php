<?php
namespace Yaps\Controllers\trackerNamespace;
class debugController extends \Yaps\YapsController{
	function defaultAct(){

}

function backupxmlRawAct(){

//echo 'xxx';
echo ($this->yaps->Deadline->backupxml());
//exit;

	}


}
