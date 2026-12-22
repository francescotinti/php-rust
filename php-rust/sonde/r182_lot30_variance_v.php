<?php
spl_autoload_register(function($c){echo "load $c\n";});
class A{function m():X{}}
class B extends A{function m():Y{}}
class C extends B{function m():Z{}}
echo "ok";
