<?php
class A { function m() { return 1; } } try { $f = A::m(...); var_dump($f()); } catch (Error $e) { echo $e->getMessage(); }
