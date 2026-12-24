<?php
$o=new stdClass; $k="\0x"; foreach([fn()=>$o->$k, fn()=>$o->$k=1, fn()=>isset($o->$k), fn()=>empty($o->$k), fn()=>$o->$k ?? 5, fn()=>property_exists($o,$k), fn()=>$o->{"\0"}, fn()=>$o->{""}, fn()=>$o->{"a\0b"}=1, fn()=>(array)$o] as $i=>$c){ try { var_dump($c()); } catch (Error $e) { echo $i,": ",get_class($e),": ",str_replace("\0","\\0",$e->getMessage()),"\n"; } }
