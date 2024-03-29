<?php
class TrackerQuestion{
var $id;
var $title;
var $product;
var $uid;
var $description;
var $user;
}

class TrackerQuestions {
function __construct($db){
$this->db=$db;

$this->items_sql="select tq.id, tq.uid, u.login user, tq.title, tq.product, tq.text, tq.timestamp from tracker_questions tq left join users u on u.uid=tq.uid";

}

function add($obj){
$product="NULL";
if($obj->product){
$product=$obj->product;
}

$sql[]="insert into tracker_questions (uid, title, product, text) values ($obj->uid,\"$obj->title\",$product,\"$obj->text\")";
$sql[]="select @@identity";
//echo $sql;

$this->db->execute($sql);
var_dump($sql,$this->db->errors);exit;
foreach($this->db->dataset as $v){
return $v['@@identity'];

//var_dump($sql,$db->errors);

}


}



function delete($ids){

$ids_=join($ids,",");
$sql[]="delete from tracker_questions where id in ($ids_)";
$sql[]="select from tracker_questions where id in ($ids_)";

$this->db->execute($sql);
//echo $sql;
//exit;
return (count($this->db->dataset)==0);

}





function mapper($dataset){
$x=array();
foreach($dataset as $v){
$obj=new TrackerQuestion;
$obj->id=$v['id'];
$obj->uid=$v['uid'];
$obj->product=@$v['product'];
$obj->title=$v['title'];
$obj->text=$v['text'];
$obj->timestamp=$v['timestamp'];
$obj->user=$v['user'];
$x[]=$obj;
}

return $x;

}


function itemsByProduct($product=''){
if($product){
$sql=$this->items_sql." where product=$product";
}else{
$sql=$this->items_sql." where product is NULL";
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
$sql="update tracker_questions set title=\"$obj->title\", text=\"$obj->text\" where id=$obj->id";
echo $sql;

$this->db->execute($sql);

//exit;

return true;

}




}
