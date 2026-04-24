<?php

/**
 * @package Tracker
 */

namespace Yaps\Controllers\trackerNamespace;

/**
 * Products controller
 */
class productsController extends \Yaps\YapsController
{
    /**
     * default action
     */
    public function defaultAct()
    {
        // get level product id
        $id = @$_REQUEST['id'];

        // if product is defined
        if ($id) {

            // get child products list
            $objs = $this->yaps->Tracker->products->item(@$_REQUEST['id']);

            // process each product in list
            foreach ($objs as $obj) {

                // get path
                $path = $this->yaps->Tracker->products->getPath($obj->parent);
                // init path buffer
                $spath = [];
                // add root to path buffer
                $spath[] = '<a href=' . $this->yaps->config['site_path'] . '/tracker/products/>Products</a>';
                // process each level
                foreach ($path as $v) {
                    // add item to path buffer
                    $spath[] = '<a href=' . $this->yaps->config['site_path'] . '/tracker/products/' . $v['id'] . '>' . $v['name'] . '</a>';
                }
                // add link to current level in path
                $spath[] = $obj->name;
                //print path
                echo "<br>Path: " . join(' / ', $spath);

                //print title
                echo "<h2>Product info</h2>";

                echo "id: " . $obj->id . "<br>";
                echo "name: " . $obj->name . "<br>";
                echo "description: " . $obj->description . "<br>";

                echo "[ <a href=" . $this->yaps->config['site_path'] . "/tracker/products/edit/$obj->id> Edit product </a> ]";
            }
        }

        // print title
        echo "<h2>Products list</h2>";

        // print all products table or child products table


        // init table buffer and add table head
        $s = "<tr><th>&nbsp</th><th>ID</th><th>Owner</th><th>Name</th><th>Description</th></tr>";
        // get prodcts and process them
        $items = $this->yaps->Tracker->products->items($id);
        // process all items
        foreach ($items as $v) {
            $s .= "<tr><td><input name=ids[] value=\"$v->id\" type=checkbox></td>
<td><a href=" . $this->yaps->config['site_path'] . "/tracker/products/$v->id>$v->id</a></td><td>$v->owner</td><td>$v->name</td><td>$v->description</td></tr>";
        }

        // if items found
        if (count($items)) {

            // print table
            echo "<form action=" . $this->yaps->config['site_path'] . ">";
            echo "<table border=1>$s</table>";
            echo "<p>";
            echo "<input type=submit value=\"Delete\">\n";
            echo "<input type=hidden name=ns value=tracker>\n";
            echo "<input type=hidden name=controller value=products>\n";
            echo "<input type=hidden name=action value=delete>\n";
            echo "</form>";

            // in other case
        } else {
            // print message
            echo "Products not found";
        }

        // print title
        echo "<h2>Add product</h2>";

        // init form
        $f = new \Yaps\Tools\Formgen\FormgenForm();

        // add fields
        $f->AddField('Name', 'name', '', '', 'Product name');
        $f->AddField('Description', 'description', '', 'textarea', 'Product description');
        // add hidden fields


        $f->AddHiddenField('ns', 'tracker');
        $f->AddHiddenField('controller', 'products');
        $f->AddHiddenField('action', 'add');
        //if parent is defined
        if ($id) {
            // pass it to form
            $f->AddHiddenField('parent', $id);
        }
        // add form action
        $f->action = $this->yaps->config['site_path'];
        // set label for submit button
        $f->submitlabel = "Add product";
        // print form
        echo $f->render();
    }
    /**
     * Add prodct form
     */
    public function addfrmAct()
    {
        // init form
        $f = new \Yaps\Tools\Formgen\FormgenForm();
        // add fields
        $f->AddField('Date', 'date', '', '', 'Deadline date');
        $f->AddField('Name', 'name', '', '', 'Deadline name');
        $f->AddField('Description', 'description', '', 'textarea', 'Dealine description');
        // add hidden fields
        $f->AddHiddenField('ns', 'deadline');
        $f->AddHiddenField('controller', 'dates');
        $f->AddHiddenField('action', 'add');
        // add form action
        $f->action = $this->yaps->config['site_path'];
        // set label for submit button
        $f->submitlabel = "Add date";
        // print form
        echo $f->render();
    }

    /**
    * Add product command action
    */
    public function addCmdAct()
    {
        // init product object
        $obj = new \Tracker\Product();
        $obj->owner = $_SESSION['uid'];
        $obj->parent = @$_REQUEST['parent'];
        $obj->name = $_REQUEST['name'];
        $obj->description = $_REQUEST['description'];
        // add object
        return $this->yaps->Tracker->products->add($obj);
    }
    /**
     * delete products command action
     */
    public function deleteCmdAct()
    {
        return $this->yaps->Tracker->products->delete($_REQUEST['ids']);
    }
    /**
     * Edit product form action
     */
    public function editfrmAct()
    {
        // get questions list with id
        $objs = $this->yaps->Tracker->products->item(@$_REQUEST['id']);

        // process each product in list
        foreach ($objs as $obj) {
            //print title
            echo "<h2>Edit product</h2>";

            // init form
            $f = new \Yaps\Tools\Formgen\FormgenForm();
            // add fields
            $f->AddField('Name', 'name', $obj->name, '', 'Product name');
            $f->AddField('Description', 'description', $obj->description, 'textarea', 'Product description');
            // add hidden fields
            $f->AddHiddenField('id', $obj->id);
            $f->AddHiddenField('ns', 'tracker');
            $f->AddHiddenField('controller', 'products');
            $f->AddHiddenField('action', 'save');
            // add form action
            $f->action = $this->yaps->config['site_path'];
            // set label for submit button
            $f->submitlabel = "Save product";

            //print form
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
