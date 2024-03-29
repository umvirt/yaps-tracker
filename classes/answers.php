<?php
class TrackerAnswer{
var $id;
var $question;
var $parent;
var $text;
var $user;
}

class TrackerAnswers {
function __construct($db){
$this->db=$db;

$this->items_sql="select ta.id, ta.uid, ta.question, u.login user, ta.parent, ta.text, ta.timestamp from tracker_answers ta left join users u on u.uid=ta.uid";

}

function add($obj){
$parent="NULL";
if($obj->parent){
$parent=$obj->parent;
}

$sql[]="insert into tracker_answers (uid, question, parent, text) values ($obj->uid,$obj->question,$parent,\"$obj->text\")";
$sql[]="select @@identity";
//echo $sql;

$this->db->execute($sql);
//var_dump($sql,$this->db->errors);exit;
foreach($this->db->dataset as $v){
return $v['@@identity'];

//var_dump($sql,$db->errors);

}


}



function delete($ids){

$ids_=join($ids,",");
$sql[]="delete from tracker_answers where id in ($ids_)";
$sql[]="select from tracker_answers where id in ($ids_)";

$this->db->execute($sql);
//echo $sql;
//exit;
return (count($this->db->dataset)==0);

}





function mapper($dataset){
$x=array();
foreach($dataset as $v){
$obj=new TrackerAnswer;
$obj->id=$v['id'];
$obj->uid=$v['uid'];
$obj->parent=@$v['parent'];
$obj->question=$v['question'];
$obj->text=$v['text'];
$obj->timestamp=$v['timestamp'];
$obj->user=$v['user'];
$x[]=$obj;
}

return $x;

}



function itemsByQuestion($question, $parent=''){
if($parent){
$sql=$this->items_sql." where question=$question and parent=$parent";
}else{
$sql=$this->items_sql." where question=$question and parent is NULL";
}



//var_dump($sql, $this->db->errors);

//$sql.=" where r.`release`=\"$release\"";
//$sql.=" order by p.id";
$this->db->execute($sql);
return $this->mapper($this->db->dataset);
}



function items(){
$sql=$this->items_sql;
//var_dump($sql, $this->db->errors);

//$sql.=" where r.`release`=\"$release\"";
//$sql.=" order by p.id";
$this->db->execute($sql);
return $this->mapper($this->db->dataset);
}



/*
function actualitems(){
$sql=$this->items_sql." where date>=current_date() order by date";
//$sql.=" where r.`release`=\"$release\"";
//$sql.=" order by p.id";
$this->db->execute($sql);
return $this->mapper($this->db->dataset);
}

*/

function item($id){
$sql=$this->items_sql." where id=$id";
$this->db->execute($sql);
return $this->mapper($this->db->dataset);
}

/*
function dates(){
$sql=$this->datecount_sql." group by date";
//$sql.=" where r.`release`=\"$release\"";
//$sql.=" order by p.id";
$this->db->execute($sql);
return $this->db->dataset;
}

*/
function save($obj){
$sql="update tracker_answers set text=\"$obj->text\" where id=$obj->id";
echo $sql;

$this->db->execute($sql);

//exit;

return true;

}




}
