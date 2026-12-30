<?php
class D { function __construct(...$x) { echo "D ctor\n"; } function __destruct() { echo "D dies\n"; } }
function g() { new D(yield 1, yield 2); echo "built\n"; }
$g = g(); $g->current(); $g->send('a'); $g->send('b'); echo "A\n";
function k() { new D(yield 1); }
$g = k(); $g->current(); unset($g); echo "B\n";
$g = k(); $g->current(); try { $g->throw(new Exception("t")); } catch (Exception $e) { echo "caught\n"; }
function f() { try { new D(yield 1); } finally { echo "fin\n"; } }
$g = f(); $g->current(); unset($g);
echo "end\n";
