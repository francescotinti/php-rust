<?php
function t($f){ try { $f(); echo "ok\n"; } catch (Error $e) { echo get_class($e),": ",$e->getMessage(),"\n"; } } t(function(){ $s = "abc"; unset($s[0]); }); t(function(){ $a = ["k"=>"abc"]; unset($a["k"][0]); }); t(function(){ $o = new stdClass; $o->p = "str"; unset($o->p[1]); }); t(function(){ $s = "abc"; $r = &$s; unset($r[0]); }); t(function(){ $n = null; unset($n[0]); });
