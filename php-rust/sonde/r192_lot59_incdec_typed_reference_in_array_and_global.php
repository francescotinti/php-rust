<?php
class C { public int $i = PHP_INT_MAX; } $c = new C; $a = [&$c->i]; try { $a[0]++; } catch (TypeError $e) { echo $e->getMessage(), "\n"; } function g() { global $c; $x = &$c->i; try { $x++; } catch (TypeError $e) { echo $e->getMessage(), "\n"; } } g(); $n = PHP_INT_MAX; $q = &$n; $q++; var_dump($n, $c->i === PHP_INT_MAX);
