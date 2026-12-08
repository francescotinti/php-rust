<?php
class K { function __construct(public $x=0, $t=0) { if ($t) throw new Exception("c"); } function __destruct() { echo "[Kd{$this->x}]"; } }
class L extends K { function __construct($t) { parent::__construct(7, $t); } }
function mk($t) { return new K(1, $t); }
try { new K(2, 1); } catch (Exception $e) { echo "A "; } unset($e); echo "| ";
try { $k = mk(1); } catch (Exception $e) { echo "B "; } unset($e); echo "| ";
try { new L(1); } catch (Exception $e) { echo "C "; } unset($e); echo "| ";
try { $r = new ReflectionClass('K'); $r->newInstance(4, 1); } catch (Exception $e) { echo "D "; } unset($e); echo "| ";
try { new K(...['x' => 5, 'zz' => 1]); } catch (Error $e) { echo "E "; } unset($e); echo "| ";
try { $o = new K(6); $o->__construct(6, 1); } catch (Exception $e) { echo "F "; } unset($e, $o); echo "| ";
try { new L(); } catch (Error $e) { echo "G "; } unset($e); echo "| ";
function outer() { new K(y: 1); }
try { outer(); } catch (Error $e) { echo "H "; } unset($e); echo "| ";
echo "end\n";
new K(8, 1);
