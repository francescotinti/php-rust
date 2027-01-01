<?php
class B{function __get($n){return [1];}} $a=new B; $a->x[]=2; $r=&$a->x; function f(&$q){} f($a->y); foreach($a->z as &$v); unset($a->x[0]); echo 'k';
