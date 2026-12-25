<?php
trait Tx { public static function n() { static $i = 0; return ++$i; } }
class P1 { use Tx; }
eval('class P2 { use Tx; } class P3 { use Tx { n as m; } }');
var_dump(P1::n(), P2::n(), P3::n(), P3::m(), P1::n(), P2::n(), P3::m());

