<?php
class A { public $p { get => 5; } public $q = 1; }
$a = new A; var_dump(reset($a), key($a), next($a), key($a));
