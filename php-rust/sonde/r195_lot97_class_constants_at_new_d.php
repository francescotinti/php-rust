<?php
spl_autoload_register(function($n){echo "[$n]";eval("class $n{const Z='$n';}");}); class A{const X=B::Z;public static $s=C::Z;public $p=D::Z;const Y=E::Z;} var_dump(new A);echo A::$s,A::X;var_dump(new A);
