<?php
class K { function mk() { return function () { static $n = 0; return ++$n; }; } } $k = new K; $a = $k->mk(); $a(); $a(); unset($a); $b = $k->mk(); echo $b(), "\n";
