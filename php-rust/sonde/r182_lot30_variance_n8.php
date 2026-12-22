<?php
spl_autoload_register(function($c){echo "load $c\n";});
interface J{function m():X;}
interface K extends J{function m():Y;}
echo "ok";
