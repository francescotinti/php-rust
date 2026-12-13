<?php
class C { public static int $s = 1; } C::$s += 1.5; var_dump(C::$s);
