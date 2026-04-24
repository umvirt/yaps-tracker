<?php

namespace Yaps\Controllers\trackerNamespace;

class defaultController extends \Yaps\YapsController
{
    public function defaultAct()
    {

        $id = @$_REQUEST['id'];

        echo "<h2>Products tree</h2>";


        if ($id) {


            $objs = $this->yaps->Tracker->products->item(@$_REQUEST['id']);

            //var_dump($obj);
            //exit;
            foreach ($objs as $obj) {

                $path = $this->yaps->Tracker->products->getPath($obj->parent);
                //var_dump($path);


                //        if(count($path)){
                $spath = [];
                $spath[] = '<a href=' . $this->yaps->config['site_path'] . '/tracker/>Products</a>';
                foreach ($path as $v) {
                    $spath[] = '<a href=' . $this->yaps->config['site_path'] . '/tracker/' . $v['id'] . '>' . $v['name'] . '</a>';
                }
                $spath[] = $obj->name;
                echo "<br>Path: " . join(' / ', $spath);
                //      }

            }

            //echo "<h2>Products list</h2>";

        }


        //echo "<h2>Products tree</h2>";


        //$s="<tr><th>&nbsp</th><th>ID</th><th>Owner</th><th>Name</th><th>Description</th></tr>";
        $s = "";
        $items = $this->yaps->Tracker->products->items($id);

        foreach ($items as $v) {
            $s .= "<li><a href=" . $this->yaps->config['site_path'] . "/tracker/" . $v->id . ">" . $v->name . "</a>";
            //$s.="<tr><td><input name=ids[] value=\"$v->id\" type=checkbox></td>
            //<td><a href=".$this->yaps->config['site_path']."/tracker/products/$v->id>$v->id</a></td><td>$v->owner</td><td>$v->name</td><td>$v->description</td></tr>";
        }


        if (count($items)) {
            /*
            echo "<form action=".$this->yaps->config['site_path'].">";
            echo "<table border=1>$s</table>";
            echo "<p>";
            echo "<input type=submit value=\"Delete\">\n";
            echo "<input type=hidden name=ns value=tracker>\n";
            echo "<input type=hidden name=controller value=products>\n";
            echo "<input type=hidden name=action value=delete>\n";
            echo "</form>";
            */

            echo "<ul>$s</ul>";

            /*
            $f=new Formgen_Form();


            $f->AddField('Title','title','','','Question title');
            $f->AddField('Text','text','','textarea','Question text');



            $f->AddHiddenField('ns','tracker');
            $f->AddHiddenField('controller','questions');
            $f->AddHiddenField('action','add');
            $f->AddHiddenField('product',$id);

            $f->action=$this->yaps->config['site_path'];
            $f->submitlabel="Add date";


            echo $f->render();
            */








        } else {
            echo "<p>Products not found</p>";
        }




        if ($id) {

            $s = "";
            $items = $this->yaps->Tracker->questions->items($id);

            foreach ($items as $v) {
                $s .= "<li><a href=" . $this->yaps->config['site_path'] . "/tracker/question/" . $v->id . ">" . $v->title . "</a>";

            }

            echo "<h2>Questions</h2>";


            echo "<ul>$s</ul>";

            //echo "<h2>Questions</h2>";



            echo "<h2>Add question</h2>";


            $f = new \Yaps\Tools\Formgen\FormgenForm();


            $f->AddField('Title', 'title', '', '', 'Question title');
            $f->AddField('Text', 'text', '', 'textarea', 'Question text');



            $f->AddHiddenField('ns', 'tracker');
            $f->AddHiddenField('controller', 'questions');
            $f->AddHiddenField('action', 'add');
            $f->AddHiddenField('product', $id);

            $f->action = $this->yaps->config['site_path'];
            $f->submitlabel = "Add date";


            echo $f->render();

        }




    }


    public function questionAct()
    {

        $answer = @$_REQUEST['answer'];



        $objs = $this->yaps->Tracker->questions->item(@$_REQUEST['id']);

        foreach ($objs as $q) {


            if ($q->product) {
                $path = $this->yaps->Tracker->products->getPath($q->product);
                $spath = [];
                //                $spath[]='<a href='.$this->yaps->config['site_path'].'/tracker/>Products</a>';
                foreach ($path as $v) {
                    $spath[] = '<a href=' . $this->yaps->config['site_path'] . '/tracker/' . $v['id'] . '>' . $v['name'] . '</a>';
                }
                //              $spath[]=$obj->name;
                echo "<br>Path: " . join(' / ', $spath);
                //      }

            }


            echo "<h2>" . $q->title . "</h2>";
            echo '#' . $q->id . "<br>";

            echo $q->text;


            echo "<p align=right> @" . $q->user . " (" . $q->uid . ") <br>" . $q->timestamp . "</p>";

            echo "<h2>Answers</h2>";

            $answers = $this->yaps->Tracker->answers->itemsByQuestion($q->id, $answer);

            foreach ($answers as $ans) {

                echo '#' . $ans->id . "<br>";
                echo $ans->text;
                echo "<p align=right> @" . $ans->user . " (" . $ans->uid . ") <br>" . $ans->timestamp . "</p>";

            }


            echo "<h2>Add answer</h2>";



            $f = new \Yaps\Tools\Formgen\FormgenForm();


            $f->AddField('Text', 'text', '', 'textarea', 'Answer text');



            $f->AddHiddenField('ns', 'tracker');
            $f->AddHiddenField('controller', 'answers');
            $f->AddHiddenField('action', 'add');
            $f->AddHiddenField('question', $q->id);
            $f->AddHiddenField('parent', $answer);
            $f->action = $this->yaps->config['site_path'];
            $f->submitlabel = "Add date";


            echo $f->render();





        }

    }




}
