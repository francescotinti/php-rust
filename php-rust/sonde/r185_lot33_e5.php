<?php
function g(): string|false { return strpos("abc","z"); } var_dump(g()); function h(): int|false { return strpos("abc","c"); } var_dump(h()); function k(array|false $a) { return $a; } var_dump(k(false), k([1])); try { k(true); } catch (TypeError $e) { echo $e->getMessage(); }
