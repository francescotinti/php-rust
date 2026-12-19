<?php
function t($f){ try { $f(); echo "ok\n"; } catch (Error $e) { echo get_class($e),": ",$e->getMessage(),"\n"; } } foreach (["lvl1", "1", 1, "1x", [], ""] as $k) { t(function() use ($k) { $s = "test"; unset($s[$k]["b"]); }); t(function() use ($k) { $s = "test"; unset($s[$k]->p); }); t(function() use ($k) { $o = new stdClass; $o->p = "test"; unset($o->p[$k]["b"]); }); }
