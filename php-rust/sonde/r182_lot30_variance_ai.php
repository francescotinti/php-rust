<?php
spl_autoload_register(function($c){echo "load $c\n";});
interface Y{}
class A{function m():object{}}
class B extends A{function m():X&Y{}}
echo "ok";
