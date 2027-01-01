<?php
class A extends DateTime {
    static function createFromFormat($f, $d, $z = null) { return false; }
}
echo "ok\n";
