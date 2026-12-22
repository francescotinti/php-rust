<?php
spl_autoload_register(function($c){echo "load $c\n";});
interface Y{}
class A{function m():object|int{}}
class B extends A{function m():(X&Y)|Z{}}
echo "ok";
