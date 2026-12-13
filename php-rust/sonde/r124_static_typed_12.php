<?php
class C { public static iterable $s = []; public static mixed $m; } C::$s = new ArrayIterator([]); C::$m = 1; try { C::$s = 1; } catch (TypeError $e) { echo $e->getMessage(); }
