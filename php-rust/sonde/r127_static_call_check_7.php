<?php
class A { function m() { return 1; } } $c = "A"; $m = "m"; try { var_dump($c::$m()); } catch (Error $e) { echo $e->getMessage(); } try { var_dump($c::m()); } catch (Error $e) { echo $e->getMessage(); }
