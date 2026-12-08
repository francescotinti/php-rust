<?php
class K { function __construct(public $x=0, $t=0) { if ($t) throw new Exception("c"); } function __destruct() { echo "[Kd{$this->x}]"; } }
function thr() { throw new Exception("a"); }
function g() { yield 1; new K(3, 1); }
try { new K(1, thr()); } catch (Exception $e) { echo "A "; } unset($e); echo "| ";
try { foreach (g() as $v) {} } catch (Exception $e) { echo "B "; } unset($e); echo "| ";
try { array_map(fn($x) => new K($x, 1), [4]); } catch (Exception $e) { echo "C "; } unset($e); echo "| ";
try { $c = 'K'; new $c(5, 1); } catch (Exception $e) { echo "D "; } unset($e); echo "| ";
try { $o = new K(6, 0); $o = new K(7, 1); } catch (Exception $e) { echo "E "; } unset($e); echo "| "; unset($o); echo "| ";
try { $o = (new ReflectionClass('K'))->newInstanceArgs([8, 1]); } catch (Exception $e) { echo "F "; } unset($e); echo "| ";
try { $o = new K(9, 0); clone $o; $f = function() { throw new Exception; }; $f(); } catch (Exception $e) { echo "G "; } unset($e); echo "| "; unset($o); echo "| ";
echo "end\n";
