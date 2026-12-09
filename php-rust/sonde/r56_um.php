<?php
function t($l,$f){ echo "#$l "; try { echo json_encode($f()); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(),':',$e instanceof Error ? 'E' : 'x'; } echo "\n"; }
t(1, function(){ return match(5) { 1 => 'a' }; });
t(2, function(){ try { return match('x') { 1 => 'a' }; } catch (UnhandledMatchError $e) { return 'caught ' . $e->getMessage(); } });
t(3, function(){ return match(true) { false => 1 }; });
t(4, function(){ return match([1]) { 2 => 1 }; });
t(5, function(){ return match(new stdClass) { 2 => 1 }; });
t(6, function(){ return match(1.5) { 2 => 1 }; });
t(7, function(){ return match(null) { 2 => 1 }; });
t(8, function(){ return match(str_repeat('x', 30)) { 2 => 1 }; });
