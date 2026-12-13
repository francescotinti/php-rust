<?php
class C { public static int $s = 1; } function f() { return C::$s = "12"; } var_dump(f()); var_dump(C::$s += "3");
