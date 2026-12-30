<?php
class F { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "d{$this->n}\n"; } }
class T { function __destruct() { echo "T\n"; throw new Exception('dtor'); } }
function boom() { throw new Exception('x'); }
function f($a, $b) { }
try { f(new F(1), boom()); } catch (Exception $e) { echo "caught1\n"; }
$keep = new F(2); try { $x = [$keep, new F(3), boom()]; } catch (Exception $e) { echo "caught2\n"; }
function g() { try { return [new F(4), boom()]; } finally { echo "finally\n"; } }
try { g(); } catch (Exception $e) { echo "caught3\n"; }
try { echo new F(5) . boom(); } catch (Throwable $e) { echo get_class($e), "\n"; }
try { f(new T, boom()); } catch (Exception $e) { echo $e->getMessage(), ' <- ', $e->getPrevious()->getMessage(), "\n"; }
foreach ([1, 2] as $i) { try { f(new F(10 + $i), boom()); } catch (Exception $e) { echo "caught$i\n"; } }
echo "end\n";
