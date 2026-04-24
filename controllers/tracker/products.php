<?php

namespace Yaps\Controllers\trackerNamespace;

class productsController extends \Yaps\YapsController
{
    public function defaultAct()
    {

        $id = @$_REQUEST['id'];

        //echo "<h2>Products list</h2>";


        if ($id) {


            $objs = $this->yaps->Tracker->products->item(@$_REQUEST['id']);

            //var_dump($obj);
            //exit;
            foreach ($objs as $obj) {

                $path = $this->yaps->Tracker->products->getPath($obj->parent);
                //var_dump($path);


                //        if(count($path)){
                $spath = [];
                $spath[] = '<a href=' . $this->yaps->config['site_path'] . '/tracker/products/>Products</a>';
                foreach ($path as $v) {
                    $spath[] = '<a href=' . $this->yaps->config['site_path'] . '/tracker/products/' . $v['id'] . '>' . $v['name'] . '</a>';
                }
                $spath[] = $obj->name;
                echo "<br>Path: " . join(' / ', $spath);
                //      }



                echo "<h2>Edit product</h2>";


                $f = new \Yaps\Tools\Formgen\FormgenForm();


                //$f->AddField('Date','date',$obj->date,'','Deadline date');
                $f->AddField('Name', 'name', $obj->name, '', 'Product name');
                $f->AddField('Description', 'description', $obj->description, 'textarea', 'Product description');

                $f->AddHiddenField('id', $obj->id);

                $f->AddHiddenField('ns', 'tracker');
                $f->AddHiddenField('controller', 'products');
                $f->AddHiddenField('action', 'save');
                $f->action = $this->yaps->config['site_path'];
                $f->submitlabel = "Save product";

                echo $f->render();

            }
        }




        /*
        $path=$this->yaps->Tracker->products->getPath($parent);
                if(count($path)){
                        $spath=array();
                        foreach($path as $v){
                                $spath[]='<a href='.$this->yaps->config['site_path'].'/tracker/products/'.$v['id'].'>'.$v['name'].'</a>';
                        }
                        echo "<br>Path: ".'<a href='.$this->yaps->config['site_path'].'/tracker/products/>Products</a>'." : ".join(' : ', $spath);
                }

        */

        echo "<h2>Products list</h2>";


        $s = "<tr><th>&nbsp</th><th>ID</th><th>Owner</th><th>Name</th><th>Description</th></tr>";

        $items = $this->yaps->Tracker->products->items($id);

        foreach ($items as $v) {
            $s .= "<tr><td><input name=ids[] value=\"$v->id\" type=checkbox></td>
<td><a href=" . $this->yaps->config['site_path'] . "/tracker/products/$v->id>$v->id</a></td><td>$v->owner</td><td>$v->name</td><td>$v->description</td></tr>";
        }


        if (count($items)) {

            echo "<form action=" . $this->yaps->config['site_path'] . ">";
            echo "<table border=1>$s</table>";
            echo "<p>";
            echo "<input type=submit value=\"Delete\">\n";
            echo "<input type=hidden name=ns value=tracker>\n";
            echo "<input type=hidden name=controller value=products>\n";
            echo "<input type=hidden name=action value=delete>\n";
            echo "</form>";


        } else {
            echo "Products not found";
        }

        echo "<h2>Add product</h2>";


        $f = new \Yaps\Tools\Formgen\FormgenForm();


        $f->AddField('Name', 'name', '', '', 'Product name');
        $f->AddField('Description', 'description', '', 'textarea', 'Product description');



        $f->AddHiddenField('ns', 'tracker');
        $f->AddHiddenField('controller', 'products');
        $f->AddHiddenField('action', 'add');

        if ($id) {
            $f->AddHiddenField('parent', $id);
        }

        $f->action = $this->yaps->config['site_path'];
        $f->submitlabel = "Add product";


        echo $f->render();




    }

    public function addfrmAct()
    {

        $f = new \Yaps\Tools\Formgen\FormgenForm();


        $f->AddField('Date', 'date', '', '', 'Deadline date');
        $f->AddField('Name', 'name', '', '', 'Deadline name');
        $f->AddField('Description', 'description', '', 'textarea', 'Dealine description');



        $f->AddHiddenField('ns', 'deadline');
        $f->AddHiddenField('controller', 'dates');
        $f->AddHiddenField('action', 'add');
        $f->action = $this->yaps->config['site_path'];
        $f->submitlabel = "Add date";


        echo $f->render();
    }


    public function addCmdAct()
    {

        $obj = new TrackerProduct();
        $obj->owner = $_SESSION['uid'];
        $obj->parent = @$_REQUEST['parent'];
        $obj->name = $_REQUEST['name'];
        $obj->description = $_REQUEST['description'];

        return $this->yaps->Tracker->products->add($obj);
    }


    public function deleteCmdAct()
    {

        $this->yaps->Tracker->products->delete($_REQUEST['ids']);

    }


    public function editfrmAct()
    {

        $objs = $this->yaps->Deadline->dates->item(@$_REQUEST['id']);

        //var_dump($obj);
        //exit;
        foreach ($objs as $obj) {

            $f = new \Yaps\Tools\Formgen\FormgenForm();


            $f->AddField('Date', 'date', $obj->date, '', 'Deadline date');
            $f->AddField('Name', 'name', $obj->name, '', 'Deadline name');
            $f->AddField('Description', 'description', $obj->description, 'textarea', 'Dealine description');

            $f->AddHiddenField('id', $obj->id);

            $f->AddHiddenField('ns', 'deadline');
            $f->AddHiddenField('controller', 'dates');
            $f->AddHiddenField('action', 'save');
            $f->action = $this->yaps->config['site_path'];
            $f->submitlabel = "Save date";

            echo $f->render();


        }


    }


    public function saveCmdAct()
    {

        $objs = $this->yaps->Tracker->products->item(@$_REQUEST['id']);

        foreach ($objs as $obj) {


            //$obj=new DeadlineDate();
            //$obj->owner=$_SESSION['uid'];
            //$obj->date=$_REQUEST['date'];
            $obj->name = $_REQUEST['name'];
            $obj->description = $_REQUEST['description'];

            return $this->yaps->Tracker->products->save($obj);
            //exit;
        }

    }


}
