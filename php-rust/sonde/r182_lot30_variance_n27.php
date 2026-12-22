<?php
spl_autoload_register(function($c){echo "load $c\n";});
class A{function m(): X|Y{}}
class B extends A{function m(): Y|X{}}
echo "ok";
