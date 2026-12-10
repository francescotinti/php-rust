<?php
try { assert(0 && function() { class P { public private(set) int $a = 1; final public const A = 1; private const B = 2; protected static $c = [1, 2 => 3]; var $d; static function s() { return static::class; } } }); } catch (Error $e) { echo $e->getMessage(), "\n"; }
