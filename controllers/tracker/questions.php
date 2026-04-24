<?php

/**
 * @package Tracker
 */

namespace Yaps\Controllers\trackerNamespace;

/**
 * Questions controller
 */
class questionsController extends \Yaps\YapsController
{
    /**
     * default action
     */
    public function defaultAct()
    {
        // init table buffer and add table head
        $s = "<tr><th>&nbsp</th><th>ID</th><th>UID</th><th>Title</th><th>Text</th></tr>";
        // get all questions and process them
        foreach ($this->yaps->Tracker->questions->items() as $v) {
            // add row to table buffer
            $s .= "<tr><td><input name=ids[] value=\"$v->id\" type=checkbox></td><td><a href=" . $this->yaps->config['site_path'] . "/tracker/questions/$v->id>$v->id</a></td><td>$v->uid</td><td>$v->title</td><td>$v->text</td></tr>";
        }
        // print form
        echo "<form action=" . $this->yaps->config['site_path'] . ">";
        // print table
        echo "<table border=1>$s</table>";
        echo "<p>";
        echo "<input type=submit value=\"Delete\">\n";
        echo "<input type=hidden name=ns value=tracker>\n";
        echo "<input type=hidden name=controller value=questions>\n";
        echo "<input type=hidden name=action value=delete>\n";
        echo "</form>";
    }
    /**
     * Add question form action
     */
    public function addfrmAct()
    {

        // init form
        $f = new \YAPS\Tools\Formgen\FormgenForm();
        // add fields
        $f->AddField('Title', 'title', '', '', 'Question title');
        $f->AddField('Text', 'text', '', 'textarea', 'Question text');
        // add hidden fields
        $f->AddHiddenField('ns', 'tracker');
        $f->AddHiddenField('controller', 'questions');
        $f->AddHiddenField('action', 'add');
        // add form action
        $f->action = $this->yaps->config['site_path'];
        // set label for submit button
        $f->submitlabel = "Add question";
        //print form
        echo $f->render();
    }
    /**
     * Add question command action
     */
    public function addCmdAct()
    {
        // init question object
        $obj = new \Tracker\Question();
        $obj->uid = $_SESSION['uid'];
        $obj->product = @$_REQUEST['product'];
        $obj->title = $_REQUEST['title'];
        $obj->text = $_REQUEST['text'];
        // add object
        return $this->yaps->Tracker->questions->add($obj);
    }
    /**
    * delete questions command action
    */
    public function deleteCmdAct()
    {

        return $this->yaps->Tracker->questions->delete($_REQUEST['ids']);
    }
    /**
    * Edit question form action
    */
    public function editfrmAct()
    {
        // get questions list with id
        $objs = $this->yaps->Tracker->questions->item(@$_REQUEST['id']);

        // process list
        foreach ($objs as $obj) {
            // init form
            $f = new \YAPS\Tools\Formgen\FormgenForm();
            // add fields
            $f->AddField('Title', 'title', $obj->title, '', 'Question title');
            $f->AddField('Text', 'text', $obj->text, 'textarea', 'Question text');
            // add hidden fields
            $f->AddHiddenField('id', $obj->id);
            $f->AddHiddenField('ns', 'tracker');
            $f->AddHiddenField('controller', 'questions');
            $f->AddHiddenField('action', 'save');
            // add form action
            $f->action = $this->yaps->config['site_path'];
            // set label for submit button
            $f->submitlabel = "Save question";
            // print form
            echo $f->render();
        }
    }
    /**
     * Save question command action
     */
    public function saveCmdAct()
    {
        // get questions list with id
        $objs = $this->yaps->Tracker->questions->item(@$_REQUEST['id']);
        // process each question
        foreach ($objs as $obj) {
            // overwrite values
            $obj->title = $_REQUEST['title'];
            $obj->text = $_REQUEST['text'];
            //save question
            return $this->yaps->Tracker->questions->save($obj);
        }
    }
}
