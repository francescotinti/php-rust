<?php
function t($f){ try{ $f(); }catch(Throwable $e){ echo $e->getMessage(),"\n",$e->getTraceAsString(),"\n"; } } class O{ public $p=5; } t(function(){ $a=5; sort($a); }); t(function(){ $o=new O; sort($o->p); }); t(function(){ $a=5; array_push($a,...[1,2]); }); t(function(){ $a=[new stdClass,1]; rsort($a,...[2]); }); t(function(){ $o=new O; $o->p=[new stdClass,1]; asort($o->p,2); });
