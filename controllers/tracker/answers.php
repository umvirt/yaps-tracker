<?php

/**
 * @package Tracker
 */

namespace Yaps\Controllers\trackerNamespace;

/**
 * Answers controller
 */
class answersController extends \Yaps\YapsController
{
    /**
     * default action
     */
    public function defaultAct()
    {
        // init table buffer and add table head
        $s = "<tr><th>&nbsp</th><th>ID</th><th>UID</th><th>Text</th></tr>";
        // get all questions and process them
        foreach ($this->yaps->Tracker->answers->items() as $v) {
            $s .= "<tr><td><input name=ids[] value=\"$v->id\" type=checkbox></td><td><a href=" . $this->yaps->config['site_path'] . "/tracker/answers/$v->id>$v->id</a></td><td>$v->uid</td><td>$v->text</td></tr>";
        }
        // print form
        echo "<form action=" . $this->yaps->config['site_path'] . ">";
        // print table
        echo "<table border=1>$s</table>";
        echo "<p>";
        echo "<input type=submit value=\"Delete\">\n";
        echo "<input type=hidden name=ns value=tracker>\n";
        echo "<input type=hidden name=controller value=answers>\n";
        echo "<input type=hidden name=action value=delete>\n";
        echo "</form>";
    }
    /**
     * Add answer form action
     */
    public function addfrmAct()
    {
        // init form
        $f = new \YAPS\Tools\Formgen\FormgenForm();
        // add fields
        $f->AddField('Text', 'text', '', 'textarea', 'Answer text');
        // add hidden fields
        $f->AddHiddenField('ns', 'tracker');
        $f->AddHiddenField('controller', 'answers');
        $f->AddHiddenField('action', 'add');
        // add form action
        $f->action = $this->yaps->config['site_path'];
        // set label for submit button
        $f->submitlabel = "Add answer";
        echo $f->render();
    }
    /**
     * Add answer command action
     */
    public function addCmdAct()
    {
        // init answer object
        $obj = new \Tracker\Answer();
        $obj->uid = $_SESSION['uid'];
        $obj->parent = @$_REQUEST['parent'];
        $obj->question = $_REQUEST['question'];
        $obj->text = $_REQUEST['text'];
        // add object
        return $this->yaps->Tracker->answers->add($obj);
    }
    /**
     * delete answers action
     */
    public function deleteCmdAct()
    {
        return $this->yaps->Tracker->answers->delete($_REQUEST['ids']);
    }
    /**
     * Edit answer form action
     */
    public function editfrmAct()
    {
        // get answers list with id
        $objs = $this->yaps->Tracker->answers->item(@$_REQUEST['id']);
        // process list
        foreach ($objs as $obj) {
            // init form
            $f = new \YAPS\Tools\Formgen\FormgenForm();

            // add fields
            $f->AddField('Text', 'text', $obj->text, 'textarea', 'Answer text');
            // add hidden fields
            $f->AddHiddenField('id', $obj->id);
            $f->AddHiddenField('ns', 'tracker');
            $f->AddHiddenField('controller', 'answers');
            $f->AddHiddenField('action', 'save');
            // add form action
            $f->action = $this->yaps->config['site_path'];
            // set label for submit button
            $f->submitlabel = "Save answer";
            echo $f->render();
        }
    }
    /**
     * Save answer command action
     */
    public function saveCmdAct()
    {
        // get answers list with id
        $objs = $this->yaps->Tracker->answers->item(@$_REQUEST['id']);
        // process each answer
        foreach ($objs as $obj) {
            // overwrite values
            $obj->text = $_REQUEST['text'];
            //save question
            return $this->yaps->Tracker->answers->save($obj);
        }
    }
}
