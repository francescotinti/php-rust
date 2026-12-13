<?php
class C { public static int $s = 1; } C::$s = "42"; var_dump(C::$s);
