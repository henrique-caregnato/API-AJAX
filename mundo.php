<?php
    $xml = file_get_contents("php://input");

    //Carregue a string em um objeto SimpleXMLElement
    $xmlObj = simplexml_load_string($xml);
    if((string)$xmlObj->mensagem != ""){
        echo "ola";
    }
?>