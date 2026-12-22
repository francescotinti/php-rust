<?php
spl_autoload_register(function($c){echo "load $c\n";});
class A{function m():X{}}
$o=new class extends A{function m():Y{}};
echo "ok";
