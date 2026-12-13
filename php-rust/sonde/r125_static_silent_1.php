<?php
class C { private static $p = 1; protected static $q = 1; } var_dump(isset(C::$p), isset(C::$q));
