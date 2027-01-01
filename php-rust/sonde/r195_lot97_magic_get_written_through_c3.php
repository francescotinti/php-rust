<?php
class A{function __get($n){return 5;}} function &g(){static $s=1;return $s;} function h(){return 1;} $a=new A;try{$a->o=&g();}catch(Error $e){echo $e->getMessage();}try{$a->o=&h();}catch(Error $e){echo $e->getMessage();}
