<?php
spl_autoload_register(function($c){echo "load $c\n";});
class A{function m():X&Z{}}
class B extends A{function m():X&Z{}}
echo "ok";
