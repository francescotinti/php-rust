<?php
class S { function __toString() { return "str"; } } class C { public static string $s = ""; } C::$s = new S; var_dump(C::$s);
