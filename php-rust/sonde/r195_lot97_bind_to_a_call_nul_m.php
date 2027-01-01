<?php
class T{public int $i=2;public ?A $a=null;public $u;} class M{function h(){return "zz";}} $m=new M;$t=new T;$n=null;try{$n->x=&$m->h();}catch(Error $x){echo get_class($x),$x->getMessage();}
