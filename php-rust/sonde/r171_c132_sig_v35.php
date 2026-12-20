<?php
interface I{function m(array $a = [], $b = self::K, $c = PHP_INT_MAX); const K = 1;} $o = new class implements I{function m(array|ArrayAccess $a = [1], $b = 2, $c = 3, $d = 4){}}; echo "ok";
