<?php
class A { function m(){ echo "m\n"; } } $o = new A; foreach ([5, null, [], 1.5, true, new stdClass, "m", function(){}] as $m) { try { $o->$m(); } catch (Error $e) { echo get_class($e),": ",$e->getMessage(),"\n"; } try { $o->$m(...[]); } catch (Error $e) { echo get_class($e),": ",$e->getMessage(),"\n"; } }
