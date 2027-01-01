<?php
class A{public $o;function __get($n){return 5;}} $a=new A;$b=2;$a->o=&$b;$b=3;echo $a->o;$k='zz';try{$a->$k=&$b;}catch(Error $e){echo $e->getMessage();}$a->o=new A;try{$a->o->q=&$b;}catch(Error $e){echo $e->getMessage();}
