<?php
class K{function m($a,$b,$c=0){}}
try { (new K)->m(
 c:1,
 a:2); } catch (Error $e) { echo $e->getLine(), "|", $e->getTraceAsString(), "\n"; }
