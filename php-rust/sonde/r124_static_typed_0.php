<?php
class C { public static int $s = 1; } try { C::$s = "abc"; } catch (TypeError $e) { echo $e->getMessage(); } var_dump(C::$s);
