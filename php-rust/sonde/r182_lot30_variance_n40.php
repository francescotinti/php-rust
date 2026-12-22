<?php
spl_autoload_register(function($c){echo "load $c\n"; if($c==="Y"){ eval("class Y extends X{}"); } if($c==="X"){ eval("class X{}"); } if($c==="I"){ eval("interface I{}"); }});
echo class_exists("B",false) ? "B early\n" : "B late\n";
class A{function m():X{}}
class B extends A{function m():Y{}}
echo "ok";
