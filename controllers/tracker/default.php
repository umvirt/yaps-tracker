<?php

/**
 * @package Tracker
 */

namespace Yaps\Controllers\trackerNamespace;

/**
 * default controller
 */
class defaultController extends \Yaps\YapsController
{
    /**
     * default action
     */
    public function defaultAct()
    {
        // get current product id
        $id = @$_REQUEST['id'];
        // print title
        echo "<h2>Products tree</h2>";

        // print path

        //if id is defined
        if ($id) {
            // get products list
            $objs = $this->yaps->Tracker->products->item(@$_REQUEST['id']);
            // process each product
            foreach ($objs as $obj) {
                // get path
                $path = $this->yaps->Tracker->products->getPath($obj->parent);
                // init path buffer
                $spath = [];
                // add root to path buffer
                $spath[] = '<a href=' . $this->yaps->config['site_path'] . '/tracker/>Products</a>';
                // process each level
                foreach ($path as $v) {
                    // add item to path buffer
                    $spath[] = '<a href=' . $this->yaps->config['site_path'] . '/tracker/' . $v['id'] . '>' . $v['name'] . '</a>';
                }
                // add link to current level in path
                $spath[] = $obj->name;
                //print path
                echo "<br>Path: " . join(' / ', $spath);
            }
        }

        // print tree

        // init tree buffer
        $s = "";

        // get current product childs
        $items = $this->yaps->Tracker->products->items($id);

        // process each item
        foreach ($items as $v) {
            // add child to tree buffer
            $s .= "<li><a href=" . $this->yaps->config['site_path'] . "/tracker/" . $v->id . ">" . $v->name . "</a>";
        }

        // if product's childs found
        if (count($items)) {
            //print tree buffer
            echo "<ul>$s</ul>";
            // in other case
        } else {
            // print message
            echo "<p>Products not found</p>";
        }

        // print questions


        // if product id is defined
        if ($id) {
            // init list buffer
            $s = "";
            // get questions for product
            $items = $this->yaps->Tracker->questions->items($id);
            // process each question
            foreach ($items as $v) {
                //add question to buffer
                $s .= "<li><a href=" . $this->yaps->config['site_path'] . "/tracker/question/" . $v->id . ">" . $v->title . "</a>";
            }

            // print title
            echo "<h2>Questions</h2>";

            // print questions
            echo "<ul>$s</ul>";

            // print add question form

            //print subtitle
            echo "<h2>Add question</h2>";

            // init form
            $f = new \Yaps\Tools\Formgen\FormgenForm();
            // add fields
            $f->AddField('Title', 'title', '', '', 'Question title');
            $f->AddField('Text', 'text', '', 'textarea', 'Question text');
            // add hidden fields
            $f->AddHiddenField('ns', 'tracker');
            $f->AddHiddenField('controller', 'questions');
            $f->AddHiddenField('action', 'add');
            $f->AddHiddenField('product', $id);
            // add form action
            $f->action = $this->yaps->config['site_path'];
            // set label for submit button
            $f->submitlabel = "Add question";

            //print form
            echo $f->render();
        }
    }
    /**
     * Question action
     *
     * Render a question page
     */
    public function questionAct()
    {
        //get top level answer id
        $answer = @$_REQUEST['answer'];

        //get questions list
        $objs = $this->yaps->Tracker->questions->item(@$_REQUEST['id']);

        //process each action
        foreach ($objs as $q) {
            //if product defined
            if ($q->product) {
                // get path
                $path = $this->yaps->Tracker->products->getPath($q->product);
                // init path buffer
                $spath = [];
                // add root level
                $spath[] = '<a href=' . $this->yaps->config['site_path'] . '/tracker/>Products</a>';
                // process each level
                foreach ($path as $v) {
                    // add level to buffer
                    $spath[] = '<a href=' . $this->yaps->config['site_path'] . '/tracker/' . $v['id'] . '>' . $v['name'] . '</a>';
                }
                // print buffer
                echo "<br>Path: " . join(' / ', $spath);
            }

            // print title
            echo "<h2>" . $q->title . "</h2>";

            // print question id
            echo '#' . $q->id . "<br>";

            // print question text
            echo $q->text;

            // print user info
            echo "<p align=right> @" . $q->user . " (" . $q->uid . ") <br>" . $q->timestamp . "</p>";

            // print ansvers

            // print title
            echo "<h2>Answers</h2>";

            // get answers for question and top level answer
            $answers = $this->yaps->Tracker->answers->itemsByQuestion($q->id, $answer);

            //process each question
            foreach ($answers as $ans) {

                echo '#' . $ans->id . "<br>";
                echo $ans->text;
                echo "<p align=right> @" . $ans->user . " (" . $ans->uid . ") <br>" . $ans->timestamp . "</p>";

            }

            // add answer form

            // print title

            echo "<h2>Add answer</h2>";

            // init form
            $f = new \Yaps\Tools\Formgen\FormgenForm();

            // add fields
            $f->AddField('Text', 'text', '', 'textarea', 'Answer text');
            // add hidden fields
            $f->AddHiddenField('ns', 'tracker');
            $f->AddHiddenField('controller', 'answers');
            $f->AddHiddenField('action', 'add');
            $f->AddHiddenField('question', $q->id);
            $f->AddHiddenField('parent', $answer);
            // add form action
            $f->action = $this->yaps->config['site_path'];
            // set label for submit button
            $f->submitlabel = "Add answer";

            //print form
            echo $f->render();
        }
    }
}
