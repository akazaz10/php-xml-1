<?php



class clsWarnings {

    private SimpleXMLElement $warningsXml;


    public function __construct() {
        $this->warningsXml = simplexml_load_file(__DIR__  . "/../xml/warnings.xml");

    }


    public function state(string $state) {
        $stateSearch = $this->warningsXml->xpath("//warning[@state='{$state}']");

        return $stateSearch[0]->asXml();

    }

}




