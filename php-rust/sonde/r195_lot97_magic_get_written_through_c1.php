<?php
ini_set("log_errors","0");
class A{public function __get($n){return $n;}} $a=new A;$b=[1];$a->x=&$b[0];
