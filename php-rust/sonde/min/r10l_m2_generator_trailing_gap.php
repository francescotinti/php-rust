<?php
// a generator called by name with a missing trailing required parameter: the ArgumentCountError is no longer raised at the call
function g($a, $b) { yield $a; }
try { $gen = g(a: 1); echo "#1 no error at call\n"; } catch (ArgumentCountError $e) { echo "#1 ArgumentCountError at call\n"; }
class Q { function gen($a, $b) { yield 1; } }
try { $gen = (new Q)->gen(a: 1); echo "#2 no error at call\n"; } catch (ArgumentCountError $e) { echo "#2 ArgumentCountError at call\n"; }
