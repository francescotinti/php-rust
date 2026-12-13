<?php
class A { function m() { return 1; } function t() { return (static function() { return A::m(); })(); } } try { var_dump((new A)->t()); } catch (Error $e) { echo $e->getMessage(); }
