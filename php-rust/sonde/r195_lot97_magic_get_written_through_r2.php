<?php
ini_set("log_errors","0");
class A{function __get($n){return 1;}} $a=new A; $b=2; $a->x=&$b; echo 'ok';
