<?php
class K { function m(&$p) { $p = 7; } } function mk() { global $n; $n = "w"; return new K; } $n = "v"; mk()->m($$n); var_dump(isset($v), $w);
