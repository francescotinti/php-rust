<?php
class B{function __get($n){return 1;}} $a=new B; try{$a->x[]=2;}catch(Error $e){echo $e->getMessage();} try{$a->x[0]++;}catch(Error $e){echo $e->getMessage();} try{unset($a->x[0]);}catch(Error $e){echo $e->getMessage();} try{$a->x->y=1;}catch(Error $e){echo $e->getMessage();} try{$r=&$a->x[0];}catch(Error $e){echo $e->getMessage();}
