<?php

/**
 * @package Tracker
 */

namespace Tracker;

/**
 * Question
 */
class Question
{
    /**
     * @var int $id question id
     */
    public $id;
    /**
     * @var string $id question title
     */
    public $title;
    /**
     * @var int $id product id
     */
    public $product;
    /**
     * @var string $text description text
     */
    public $text;
    /**
     * @var int $uid user uid
     */
    public $uid;
    /**
     * @var string $user question user login
     */
    public $user;
}
/**
 * Questions table interface
 */
class Questions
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
        $this->items_sql = "select tq.id, tq.uid, u.login user, tq.title, tq.product, tq.text, tq.timestamp from tracker_questions tq left join users u on u.uid=tq.uid";
    }
    /**
     * Add record
     *
     * @param \Tracker\Question $obj object to add
     * @return int row id
     */
    public function add($obj)
    {
        // set sql value for parent
        $product = "NULL";
        if ($obj->product) {
            $product = $obj->product;
        }
        // prepare sql
        $sql[] = "insert into tracker_questions (uid, title, product, text) values ($obj->uid,\"$obj->title\",$product,\"$obj->text\")";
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
        $sql[] = "delete from tracker_questions where id in ($ids_)";
        $sql[] = "select from tracker_questions where id in ($ids_)";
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
     * @return array<\Tracker\Question> questions objects list
     */
    public function mapper($dataset)
    {
        // init list
        $x = [];
        // process dataset
        foreach ($dataset as $v) {
            // create object
            $obj = new Question();
            $obj->id = $v['id'];
            $obj->uid = $v['uid'];
            $obj->product = @$v['product'];
            $obj->title = $v['title'];
            $obj->text = $v['text'];
            $obj->timestamp = $v['timestamp'];
            $obj->user = $v['user'];
            // add to list
            $x[] = $obj;
        }
        // return list
        return $x;
    }
    /**
     * Get questions for specific product
     *
     * @param int $question question id
     * @return array<\Tracker\qestion> answers objects list
     */
    public function itemsByProduct($product = '')
    {
        // prepare sql
        if ($product) {
            $sql = $this->items_sql . " where product=$product";
        } else {
            $sql = $this->items_sql . " where product is NULL";
        }
        // execute sql
        $this->db->execute($sql);
        // return list
        return $this->mapper($this->db->dataset);
    }
    /**
     * Get all questions
     *
     * @return array<\Tracker\Question> answers objects list
     */
    public function items()
    {
        // prepare sql
        $sql = $this->items_sql;
        // execute sql
        $this->db->execute($sql);
        // return list
        return $this->mapper($this->db->dataset);
    }
    /**
     * Get rows with specific id
     *
     * @param int $id row id
     * @return array<\Tracker\Question> dates objects list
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
     * @param Tracker\Question $obj object to save
     * return bool saving status
     */
    public function save($obj)
    {
        // prepare sql
        $sql[] = "update tracker_questions set title=\"$obj->title\", text=\"$obj->text\" where id=$obj->id";
        $sql[] = "select id from tracker_questions where title=\"$obj->title\" and text=\"$obj->text\" and id=$obj->id";
        // execute sql
        $this->db->execute($sql);
        // return result
        return (count($this->db->dataset) > 0);
    }
}
