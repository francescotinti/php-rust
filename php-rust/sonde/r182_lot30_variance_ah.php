<?php
spl_autoload_register(function($c){echo "load $c\n";});
class A{function m():X|object{}}
class B extends A{function m():X{}}
echo "ok";
