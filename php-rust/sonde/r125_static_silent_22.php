<?php
class C { public static $s = 1; } $o = new C; var_dump(isset($o::$s), $o::$s ?? 0, isset($o::$zz), empty($o::$zz)); echo isset(C::$s) ? "set" : "unset", C::$zz ?? C::$s;
