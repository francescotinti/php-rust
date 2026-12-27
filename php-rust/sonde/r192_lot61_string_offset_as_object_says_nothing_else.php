<?php
$str = "x"; foreach ([function() use (&$str) { ++$str[0]->bar; }, function() use (&$str) { --$str[0]->bar; }, function() use (&$str) { $str[0]->bar++; }, function() use (&$str) { $str[0]->bar--; }, function() use (&$str) { $str[0]->bar .= 'x'; }] as $f) { try { $f(); echo "ok\n"; } catch (Error $e) { echo $e->getMessage(), "\n"; } } $o = new stdClass; $o->p = null; $o->p--; var_dump($o);
