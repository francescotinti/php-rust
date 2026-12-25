<?php
trait T0 { }
trait T1 { const C = 1; public static $s = 2; public $p; }
echo new ReflectionClass('T0'), new ReflectionClass('T1');

