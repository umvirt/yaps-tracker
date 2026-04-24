<?php

/**
 * @package Tracker
 */

namespace Tracker;

/**
 * Product
 */
class Product
{
    /**
     * @var int $id product id
     */
    public $id;
    /**
     * @var string $name product name
     */
    public $name;
    /**
     * @var int $parent parent product id
     */
    public $parent;
    /**
     * @var int $owner product owner uid
     */
    public $owner;
    /**
     * @var string $name product description text
     */
    public $description;
}
/**
 * Products table interface
 */
class Products
{
    /**
     * Constructor
     *
     * @param DatabaseConnection $db database connection
     * @return void
     */
    public function __construct($db)
    {
        $this->db = $db;
        $this->items_sql = "select id, owner, name, parent, `description` from tracker_products";
    }
    /**
    * Get product information array by id
    *
    * Used to create a paths
    *
    * @param int $id product id
    * @return array
    */
    public function getProduct($id)
    {
        // prepare sql
        $sql = $this->items_sql . " where id=" . $id;
        // execute sql
        $this->db->execute($sql);
        // process a dataset
        $x = $this->db->dataset;
        if (count($x)) {
            foreach ($x as $k => $v) {
                return ['id' => $id,'name' => $v['name'],'parent' => $v['parent'], 'description' => $v['description']];
            }
        }
    }
    /**
    * Get path for product with specific id
    *
    * @param int $id product id
    * @return array
    */
    public function getPath($id)
    {
        //init path
        $path = [];
        //get bottom level
        $this->getLevel($id, $path);
        //return a path
        return $path;
    }
    /**
    * Get product path level data (Recursion)
    * @param int $id product id
    * @param path $path path array
    * @return array
    */
    public function getLevel($id, &$path)
    {
        //get current level info
        $x = $this->getProduct($id);
        // if product have a parent
        if ($x['parent']) {
            // process a parent
            $this->getLevel($x['parent'], $path);
        }
        // if product have a info
        if ($x) {
            //add product info to path
            $path[] = $x;
        }
    }
    /**
     * Add product
     *
     * @param \Tracker\Product $obj object to add
     * @return int row id
     */
    public function add($obj)
    {
        // set sql value for parent
        $parent = "NULL";
        if ($obj->parent) {
            $parent = $obj->parent;
        }
        // prepare sql
        $sql[] = "insert into tracker_products (owner, name, parent, description) values ($obj->owner,\"$obj->name\",$parent,\"$obj->description\")";
        $sql[] = "select @@identity";
        // execute sql
        $this->db->execute($sql);
        // process a dataset
        foreach ($this->db->dataset as $v) {
            return $v['@@identity'];
        }
    }
    /**
     * Delete a row
     *
     * @return bool $ids deletion status
     */
    public function delete($ids)
    {
        // prepare sql
        $ids_ = join($ids, ",");
        $sql[] = "delete from tracker_products where id in ($ids_)";
        $sql[] = "select from tracker_products where id in ($ids_)";
        // execute sql
        $this->db->execute($sql);
        //check deletion
        return (count($this->db->dataset) == 0);
    }

    /**
     * Mapper function
     *
     * Convert dataset to objects list
     *
     * @param array $dataset dataset
     * @return array<\Tracker\Product> answers objects list
     */
    public function mapper($dataset)
    {
        // init list
        $x = [];
        // process dataset
        foreach ($dataset as $v) {
            // create object
            $obj = new \Tracker\Product();
            $obj->id = $v['id'];
            $obj->owner = $v['owner'];
            $obj->parent = $v['parent'];
            $obj->name = $v['name'];
            $obj->description = $v['description'];
            // add to list
            $x[] = $obj;
        }
        // return list
        return $x;
    }
    /**
     * Get all products or products for parent
     *
     * @param int id $parent parent id
     * @return array<\Tracker\Product> answers objects list
     */
    public function items($parent = '')
    {
        // prepare sql
        if ($parent) {
            $sql = $this->items_sql . " where parent=$parent";
        } else {
            $sql = $this->items_sql . " where parent is NULL";
        }
        // execute sql
        $this->db->execute($sql);
        // return list
        return $this->mapper($this->db->dataset);
    }
    /**
     * Get rows with specific id
     *
     * @param int $id row id
     * @return array<\Tracker\Product> dates objects list
     */
    public function item($id)
    {
        // prepare sql
        $sql = $this->items_sql . " where id=$id";
        // execute sql
        $this->db->execute($sql);
        // return list
        return $this->mapper($this->db->dataset);
    }
    /**
     * Save changes in object
     *
     * @param Tracker\Answer $obj object to save
     * return bool saving status
     */
    public function save($obj)
    {
        // prepare sql
        $sql[] = "update tracker_products set name=\"$obj->name\", description=\"$obj->description\" where id=$obj->id";
        $sql[] = "select id from tracker_products where name=\"$obj->name\" and description=\"$obj->description\" and id=$obj->id";
        // execute sql
        $this->db->execute($sql);
        // return result
        return (count($this->db->dataset) > 0);
    }
}
