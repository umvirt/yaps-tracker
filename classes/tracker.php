<?php

class Tracker extends \Yaps\YapsModule
{
    public function __construct($db)
    {
        $this->db = $db;
        $this->products = new \Tracker\Products($db);
        $this->questions = new \Tracker\Questions($db);
        $this->answers = new \Tracker\Answers($db);

    }


    public function backupxml()
    {
        //return 'xxx';
        /*
        $dom = new DOMDocument('1.0', 'utf-8');
        $dom->formatOutput=true;
        $root = $dom->createElement('module');


        $dates = $dom->createElement('dates');

        foreach($this->dates->items() as $v){
        $date=$dom->createElement('dates');

        $date->appendChild($dom->createElement('id',$v->id));
        $date->appendChild($dom->createElement('date',$v->date));
        $date->appendChild($dom->createElement('name',base64_encode($v->name)));
        $date->appendChild($dom->createElement('description',base64_encode($v->description)));


        $dates->appendChild($date);

        }

        $root->appendChild($dates);



        $dom->appendChild($root);

        return $dom->saveXML();
        */

    }


    public function backup($path)
    {
        $result = $this->backupxml();

        file_put_contents($path . '/tracker.xml', $result);
    }


}
