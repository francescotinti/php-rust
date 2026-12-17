<?php
interface I { function m(int $a = null); } abstract class Ab { abstract function n($a = 1, $b); } trait T { function t(array $a = null) {} } enum E { case X; function e(int $a = null) {} } echo "ok\n";
