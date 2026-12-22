<?php
spl_autoload_register(function($c){echo "load $c\n";});
interface A{function m():X;}
class B implements A{function m():Y{}}
echo "ok";
