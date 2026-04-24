<?php

namespace Deadline;

class Date
{
    public $id;
    public $user;
    public $date;
    public $name;
    public $description;
}

class DeadlineDates
{
    public function __construct($db)
    {
        $this->db = $db;

        $this->items_sql = "select id, owner, date, name, description from deadline_dates";
        $this->datecount_sql = "select date, count(id) count from deadline_dates";


    }

    public function add($obj)
    {
        $sql[] = "insert into deadline_dates (owner, date,name,description) values ($obj->owner,\"$obj->date\",\"$obj->name\",\"$obj->description\")";
        $sql[] = "select @@identity";
        //echo $sql;

        $this->db->execute($sql);

        foreach ($this->db->dataset as $v) {
            return $v['@@identity'];
        }


    }



    public function delete($ids)
    {

        $ids_ = join($ids, ",");
        $sql[] = "delete from deadline_dates where id in ($ids_)";
        $sql[] = "select from deadline_dates where id in ($ids_)";

        $this->db->execute($sql);
        //echo $sql;
        //exit;
        return (count($this->db->dataset) == 0);

    }





    public function mapper($dataset)
    {
        $x = [];
        foreach ($dataset as $v) {
            $obj = new DeadlineDate();
            $obj->id = $v['id'];
            $obj->owner = $v['owner'];
            $obj->date = $v['date'];
            $obj->name = $v['name'];
            $obj->description = $v['description'];

            $x[] = $obj;
        }

        return $x;

    }


    public function items()
    {
        $sql = $this->items_sql;
        //$sql.=" where r.`release`=\"$release\"";
        //$sql.=" order by p.id";
        $this->db->execute($sql);
        return $this->mapper($this->db->dataset);
    }

    public function actualitems()
    {
        $sql = $this->items_sql . " where date>=current_date() order by date";
        //$sql.=" where r.`release`=\"$release\"";
        //$sql.=" order by p.id";
        $this->db->execute($sql);
        return $this->mapper($this->db->dataset);
    }



    public function item($id)
    {
        $sql = $this->items_sql . " where id=$id";
        $this->db->execute($sql);
        return $this->mapper($this->db->dataset);
    }

    public function dates()
    {
        $sql = $this->datecount_sql . " group by date";
        //$sql.=" where r.`release`=\"$release\"";
        //$sql.=" order by p.id";
        $this->db->execute($sql);
        return $this->db->dataset;
    }


    public function save($obj)
    {
        $sql = "update deadline_dates set date=\"$obj->date\", name=\"$obj->name\", description=\"$obj->description\" where id=$obj->id";
        echo $sql;

        $this->db->execute($sql);

        //exit;

        return true;

    }




}
