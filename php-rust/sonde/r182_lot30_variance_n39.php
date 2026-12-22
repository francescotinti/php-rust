<?php
spl_autoload_register(function($c){echo "load $c\n";});
echo class_exists("B",false) ? "B early\n" : "B late\n";
class A{function m():X{}}
class B extends A{function m():X{}}
echo "ok";
