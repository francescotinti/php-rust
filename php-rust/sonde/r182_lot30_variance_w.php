<?php
spl_autoload_register(function($c){echo "load $c\n";});
trait T{ abstract function m():X; }
class B{use T; function m():Y{}}
echo "ok";
