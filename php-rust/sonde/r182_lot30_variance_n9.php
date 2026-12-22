<?php
spl_autoload_register(function($c){echo "load $c\n";});
class A{static function m():X{}}
class B extends A{static function m():Y{}}
echo "ok";
