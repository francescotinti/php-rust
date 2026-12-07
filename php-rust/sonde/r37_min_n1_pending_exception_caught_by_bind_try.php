<?php
// Minimal: a pending diagnostic + a throwing error handler + a REFUSED bind inside try.
// oracle and s192: the ErrorException of the pending warning is NOT caught by the try around the bind.
// candidate: reject_static_bind flushes the queue inside the bind, so the try around the bind catches it.
class A { function m(){ return 1; } }
set_error_handler(function ($n, $s) { throw new ErrorException($s); });
function f1(){ $x = "5 apples" + 1; try { $r = (new A)->m(...)->bindTo(null); } catch (ErrorException $e) { return "CAUGHT IN BIND TRY: " . $e->getMessage(); } return 'no'; }
function f2(){ $x = "5 apples" + 1; try { $r = (fn() => 1)->bindTo(null, 'ArrayObject'); } finally { echo "[finally ran]"; } return 'no'; }
echo "#1 "; try { echo f1(), "\n"; } catch (ErrorException $e) { echo "outside: ", $e->getMessage(), "\n"; }
echo "#2 "; try { echo f2(), "\n"; } catch (ErrorException $e) { echo "outside: ", $e->getMessage(), "\n"; }
