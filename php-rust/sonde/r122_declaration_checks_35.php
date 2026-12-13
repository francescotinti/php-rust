<?php
class C { public int $p = PHP_INT_MAX; public int $q = self::X; const X = 1; } echo "ok";
