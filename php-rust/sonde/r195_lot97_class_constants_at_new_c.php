<?php
spl_autoload_register(function($n){echo "[$n]";}); class A{const X=B::Z;public static $s=C::Z;public $p=D::Z;} for($i=0;$i<2;$i++)try{new A;}catch(Error $e){echo $e->getMessage(),"
";}
