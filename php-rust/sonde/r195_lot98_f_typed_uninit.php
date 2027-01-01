<?php
class A { public int $x; public $y = 2; }
$a = new A; var_dump(reset($a), key($a), next($a));
