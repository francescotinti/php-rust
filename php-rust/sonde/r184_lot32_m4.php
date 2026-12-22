<?php
class A { function m(): mixed {} static function s(): mixed { return 3; } } try { (new A)->m(); } catch (TypeError $e) { echo $e->getMessage(), "\n"; } var_dump(A::s());
