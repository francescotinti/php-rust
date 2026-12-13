<?php
class C { public static int $s = 1; } try { C::$s .= "x"; } catch (TypeError $e) { echo $e->getMessage(); } var_dump(C::$s);
