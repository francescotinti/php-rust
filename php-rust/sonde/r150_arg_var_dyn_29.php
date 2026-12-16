<?php
class K { static function s(&$p) { $p[] = 1; } } $n = "a"; K::s($$n); K::s($$n["k"]); var_dump($a);
