<?php
spl_autoload_register(function($c){echo "load $c\n";});
class A{function m(): mysqli_result|false{}}
class B extends A{function m(): false{}}
echo "ok";
