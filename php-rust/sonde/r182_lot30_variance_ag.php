<?php
spl_autoload_register(function($c){echo "load $c\n";});
class A{function m():object|int{}}
class B extends A{function m():Y|int{}}
echo "ok";
