<?php
class K { function m(&$p) { $p = 7; return $this; } } function mk() { echo "mk "; return new K; } function nm() { echo "nm "; return "v"; } mk()->m(${nm()}); echo $v, "\n";
