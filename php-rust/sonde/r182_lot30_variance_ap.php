<?php
spl_autoload_register(function($c){echo "load $c\n"; if(in_array($c,["X","Y","P","Q"])) eval("class $c ".(($c=="Y")?"extends X":(($c=="Q")?"extends P":""))."{}");});
class A{function m():X{}
function n():P{}}
class B extends A{function m():Y{}
function n():Q{}}
echo "ok";
