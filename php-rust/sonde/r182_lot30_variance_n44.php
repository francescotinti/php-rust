<?php
spl_autoload_register(function($c){echo "load $c\n";});
class A{function m(): ArrayAccess&Countable{}}
class B extends A{function m(): ArrayObject{}}
echo "ok";
