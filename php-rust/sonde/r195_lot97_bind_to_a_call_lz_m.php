<?php
class T{public int $i=2;public ?A $a=null;public $u;} class M{function h(){return "zz";}} $m=new M;$t=new T;$n=null;try{$l=(new ReflectionClass("T"))->newLazyGhost(function($o){echo "init";});$l->u=&$m->h();var_dump($l->u);}catch(Error $x){echo get_class($x),$x->getMessage();}
