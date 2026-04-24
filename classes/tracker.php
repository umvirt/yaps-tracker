<?php

/**
 * @package Tracker
 */
/**
 * Tracker module class
 */
class Tracker extends \Yaps\YapsModule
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
        $this->products = new \Tracker\Products($db);
        $this->questions = new \Tracker\Questions($db);
        $this->answers = new \Tracker\Answers($db);

    }
    /**
     * Backup database in XML
     * @return void
     */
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
    /**
     * Backup module data to path
     *
     * @param string $path path to backup files
     */
    public function backup($path)
    {
        $result = $this->backupxml();

        file_put_contents($path . '/tracker.xml', $result);
    }
}
