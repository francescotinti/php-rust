<?php
class A { function m() { return 1; } } try { var_dump(array_map("A::m", [1])); } catch (Error $e) { echo get_class($e), ":", $e->getMessage(); }
