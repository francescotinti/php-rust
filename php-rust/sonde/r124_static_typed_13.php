<?php
trait T { public static int $s = 1; } class C { use T; } C::$s = "7"; var_dump(C::$s); try { C::$s = "x"; } catch (TypeError $e) { echo $e->getMessage(); }
