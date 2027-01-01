<?php
class A{function __get($n){throw new Exception('no');}} $a=new A;foreach(['$a->x[]=1;','$r=&$a->x;','unset($a->x[0]);','$b=1;$a->x=&$b;','$a->x[0]++;'] as $c)try{eval($c);}catch(Exception $e){echo $e->getMessage(),$e->getLine();}$a->x=1;echo 'z';
