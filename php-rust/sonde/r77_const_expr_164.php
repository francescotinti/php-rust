<?php
trait Vt { public $tp = self::class; public static $ts = [1, 2]; const TC = __TRAIT__ . self::class; function f($a = self::TC, $b = static::class . "", $c = __CLASS__) { return $a; } } class Vu { use Vt; } echo (new Vu)->f();
echo "Done\n";
