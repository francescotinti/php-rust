<?php
function g() { $x = yield 1; echo "sent $x\n"; yield 2; return 3; }
$g = g();
$current = $g->current(...); $send = $g->send(...); $valid = Closure::fromCallable([$g, 'valid']);
var_dump($current(), $send('s'), $valid(), $current instanceof Closure);
try { $g->nope(...); } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }
try { Closure::fromCallable([$g, 'nope']); } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }
