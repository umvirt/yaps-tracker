<?php

/**
 * @package Tracker
 */

namespace Tracker;

/**
 * Answer for question
 */
class Answer
{
    /**
     * @var int $id row id
     */
    public $id;
    /**
     * @var int $question question id
     */
    public $question;
    /**
     * @var int $parent parent row id
     */
    public $parent;
    /**
     * @var string $text text
     */
    public $text;
    /**
     * @var int $uid user uid
     */
    public $uid;
    /**
     * @var string $user answer user login
     */
    public $user;
}
/**
 * Answers table interface
 */
class Answers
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
        $this->items_sql = "select ta.id, ta.uid, ta.question, u.login user, ta.parent, ta.text, ta.timestamp from tracker_answers ta left join users u on u.uid=ta.uid";
    }
    /**
     * Add record
     *
     * @param \Tracker\Answer $obj object to add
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
        $sql[] = "insert into tracker_answers (uid, question, parent, text) values ($obj->uid,$obj->question,$parent,\"$obj->text\")";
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
        $sql[] = "delete from tracker_answers where id in ($ids_)";
        $sql[] = "select id from tracker_answers where id in ($ids_)";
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
     * @return array<\Tracker\Answer> answers objects list
     */
    public function mapper($dataset)
    {
        // init list
        $x = [];
        // process dataset
        foreach ($dataset as $v) {
            // create object
            $obj = new Answer();
            $obj->id = $v['id'];
            $obj->uid = $v['uid'];
            $obj->parent = @$v['parent'];
            $obj->question = $v['question'];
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
     * Get answers for specific question
     *
     * @param int $question question id
     * @return array<\Tracker\Answer> answers objects list
     */
    public function itemsByQuestion($question, $parent = '')
    {
        // prepare sql
        if ($parent) {
            $sql = $this->items_sql . " where question=$question and parent=$parent";
        } else {
            $sql = $this->items_sql . " where question=$question and parent is NULL";
        }
        // execute sql
        $this->db->execute($sql);
        // return list
        return $this->mapper($this->db->dataset);
    }
    /**
     * Get all answers
     *
     * @return array<\Tracker\Answer> answers objects list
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
     * @return array<\Tracker\Answer> dates objects list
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
        $sql[] = "update tracker_answers set text=\"$obj->text\" where id=$obj->id";
        $sql[] = "select id from tracker_answers where text=\"$obj->text\" and id=$obj->id";
        // execute sql
        $this->db->execute($sql);
        // return result
        return (count($this->db->dataset) > 0);
    }
}
