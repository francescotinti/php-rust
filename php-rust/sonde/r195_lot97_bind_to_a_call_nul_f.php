<?php
class T{public int $i=2;public ?A $a=null;public $u;} function h(){return "zz";}$t=new T;$n=null;try{$n->x=&h();}catch(Error $x){echo get_class($x),$x->getMessage();}
