<?php
spl_autoload_register(function($c){echo "load $c\n";});
class A{function m():Y|Generator{}}
class B extends A{function m():Generator{yield;}}
echo "ok";
