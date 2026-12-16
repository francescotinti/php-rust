<?php
class K { function s(&$p) { $p = 7; } static function t(&$p) { $p = 8; } } $n = "v"; (new K)->s($$n); echo $v; K::t($$n); echo $v, "\n";
