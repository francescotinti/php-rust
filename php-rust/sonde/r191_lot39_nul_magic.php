<?php
class M { function __get($n){ echo "get\n"; return $this->$n; } function __set($n,$v){ echo "set\n"; $this->$n = $v; } function __isset($n){ echo "isset\n"; return true; } } $o=new M; $k="\0x"; foreach([fn()=>$o->$k, fn()=>$o->$k=1, fn()=>isset($o->$k)] as $i=>$c){ try { var_dump($c()); } catch (Error $e) { echo $i,": ",str_replace("\0","\\0",$e->getMessage()),"\n"; } }
