<?php
class A { function m(){ eval('throw new Exception("x");'); } const D=self::E; const E=NOPE97; static $s=1; } try { new A; } catch (Error $e) { echo $e->getMessage(), "
", $e->getTraceAsString(), "
"; }
