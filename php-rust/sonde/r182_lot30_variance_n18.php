<?php
spl_autoload_register(function($c){echo "load $c\n";});
echo "top\n";
class A{function m():X{}}
if(true){ class B extends A{function m():Y{}} }
echo "ok";
