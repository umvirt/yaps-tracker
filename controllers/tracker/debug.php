<?php
class debugController extends Controller{
	function defaultAct(){

}

function backupxmlRawAct(){

//echo 'xxx';
echo ($this->yaps->Deadline->backupxml());
//exit;

	}


}
