<?php
class C { public static $o; } C::$o = new stdClass; C::$o->p = 1; var_dump(isset(C::$o->p), isset(C::$o->q), isset(C::$o, C::$o->p));
