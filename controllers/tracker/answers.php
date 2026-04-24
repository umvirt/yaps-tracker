<?php

namespace Yaps\Controllers\trackerNamespace;

class answersController extends \Yaps\YapsController
{
    public function defaultAct()
    {


        $s = "<tr><th>&nbsp</th><th>ID</th><th>UID</th><th>Text</th></tr>";

        foreach ($this->yaps->Tracker->answers->items() as $v) {
            $s .= "<tr><td><input name=ids[] value=\"$v->id\" type=checkbox></td><td><a href=" . $this->yaps->config['site_path'] . "/tracker/answers/$v->id>$v->id</a></td><td>$v->uid</td><td>$v->text</td></tr>";
        }

        echo "<form action=" . $this->yaps->config['site_path'] . ">";

        echo "<table border=1>$s</table>";

        echo "<p>";

        echo "<input type=submit value=\"Delete\">\n";
        echo "<input type=hidden name=ns value=tracker>\n";
        echo "<input type=hidden name=controller value=answers>\n";
        echo "<input type=hidden name=action value=delete>\n";



        echo "</form>";


    }

    public function addfrmAct()
    {

        $f = new \YAPS\Tools\Formgen\FormgenForm();


        $f->AddField('Text', 'text', '', 'textarea', 'Answer text');



        $f->AddHiddenField('ns', 'tracker');
        $f->AddHiddenField('controller', 'answers');
        $f->AddHiddenField('action', 'add');
        $f->action = $this->yaps->config['site_path'];
        $f->submitlabel = "Add date";


        echo $f->render();
    }


    public function addCmdAct()
    {

        $obj = new DeadlineDate();
        $obj->uid = $_SESSION['uid'];
        $obj->parent = @$_REQUEST['parent'];
        $obj->question = $_REQUEST['question'];
        $obj->text = $_REQUEST['text'];

        return $this->yaps->Tracker->answers->add($obj);
    }


    public function deleteCmdAct()
    {

        $this->yaps->Tracker->answers->delete($_REQUEST['ids']);

    }


    public function editfrmAct()
    {

        $objs = $this->yaps->Tracker->answers->item(@$_REQUEST['id']);

        //var_dump($obj);
        //exit;
        foreach ($objs as $obj) {

            $f = new \YAPS\Tools\Formgen\FormgenForm();


            $f->AddField('Text', 'text', $obj->text, 'textarea', 'Answer text');

            $f->AddHiddenField('id', $obj->id);

            $f->AddHiddenField('ns', 'tracker');
            $f->AddHiddenField('controller', 'answers');
            $f->AddHiddenField('action', 'save');
            $f->action = $this->yaps->config['site_path'];
            $f->submitlabel = "Save question";

            echo $f->render();


        }


    }


    public function saveCmdAct()
    {

        $objs = $this->yaps->Tracker->answers->item(@$_REQUEST['id']);

        foreach ($objs as $obj) {


            //$obj=new DeadlineDate();
            //$obj->owner=$_SESSION['uid'];
            //$obj->date=$_REQUEST['date'];
            //$obj->name=$_REQUEST['name'];
            //$obj->description=$_REQUEST['description'];

            //$obj->owner=$_SESSION['uid'];
            //$obj->product=@$_REQUEST['product'];
            //$obj->title=$_REQUEST['title'];
            $obj->text = $_REQUEST['text'];



            return $this->yaps->Tracker->answers->save($obj);
            //exit;
        }

    }


}
