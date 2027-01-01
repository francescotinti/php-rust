<?php
class B{function __get($n){return 1;} function __set($n,$v){}} $a=new B; $b=1; try{$a->x=&$b;}catch(Error $e){echo $e->getMessage();}
