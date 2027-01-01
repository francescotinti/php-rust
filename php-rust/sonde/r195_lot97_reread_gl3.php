<?php
$k=5;$GLOBALS[$k]=7;var_dump($GLOBALS[$k],$GLOBALS[5]);$k=new stdClass;try{var_dump($GLOBALS[$k]??'d');}catch(Error $e){echo $e->getMessage();}
