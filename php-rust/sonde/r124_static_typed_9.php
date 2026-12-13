<?php
class P { public static int $s = 1; } class C extends P {} try { C::$s = []; } catch (TypeError $e) { echo $e->getMessage(); } var_dump(P::$s);
