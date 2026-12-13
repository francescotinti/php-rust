<?php
class C { static int $s = 0; static function inc() { return ++static::$s; } } var_dump(C::inc(), C::inc()); try { C::$s = null; } catch (TypeError $e) { echo $e->getMessage(); }
