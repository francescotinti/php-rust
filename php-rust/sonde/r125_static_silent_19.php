<?php
class C { public static $o = null; public static $arr = [0, "", null]; } var_dump(isset(C::$o->p->q), C::$o->p ?? "d", isset(C::$arr[0]), isset(C::$arr[2]), empty(C::$arr[1]), C::$arr[5] ?? "d");
