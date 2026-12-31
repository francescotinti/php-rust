<?php
class A{public $o; public int $v{set{$this->o=1;}} public int $g{get=>4;}} class B extends A{} foreach(['A','B'] as $k) foreach(['v','g'] as $p) foreach(['A',$k] as $d) foreach(['getValue','getRawValue'] as $m) try{echo "$k$p$d$m ";var_dump((new ReflectionProperty($d,$p))->$m(new $k));}catch(Error $e){echo $e->getMessage(),"\n";}
$h=new stdClass; $h->l=['s'=>'str','i'=>5,'a'=>[1.5=>'q'],'o'=>new ArrayObject([1])]; foreach([['s',0,0],['s',0,1],['s','x',0],['i',0,0],['a',1,0],['a',1,5],['o',0,0]] as [$a,$b,$c]){ var_dump(isset($h->l[$a][$b][$c]),empty($h->l[$a][$b][$c])); }
