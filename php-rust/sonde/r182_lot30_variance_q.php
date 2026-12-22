<?php
spl_autoload_register(function($c){echo "load $c\n";});
class A{function m():X|int{}}
class B extends A{function m():int{}}
echo "ok";
