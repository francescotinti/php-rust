<?php
namespace N; class C { public static $s = 1; } var_dump(isset(C::$s), isset(\N\C::$s), isset(namespace\C::$s));
