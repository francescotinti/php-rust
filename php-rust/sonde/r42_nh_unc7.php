<?php
class D { public $n; function __construct($n){ $this->n=$n; } function __destruct(){ echo "[d{$this->n}]"; } }
function h($n,$s,$f,$l){ echo '[H:', substr($s,0,40), '@', $l, ']'; return true; }

spl_autoload_register(function($c){ echo "[auto:$c]"; });
function f($a, $b, $c = 3) { return [$a, $b, $c, func_num_args()]; }
function ft(int $a, string $b, ?D $c = null) { return [$a, $b]; }
function fd($a, $b = PHP_INT_SIZE, $c = [1, 2]) { return [$a, $b, $c]; }
function fv($a, $b, ...$r) { return [$a, $b, $r]; }
function fr(&$a, $b) { $a = 'set'; return $b; }
#[\Deprecated("old")] function fdep($a, $b) { return [$a, $b]; }
function gen($a, $b) { echo '[body]'; yield $a; yield $b; }
function gent(int $a, $b) { try { yield $a; } finally { echo '[gfin]'; } }
function gopt($a = 1, $b = 2) { yield $a; yield $b; }
class K { public $p;
  function __construct(public $x, public $y = 2, $z = null) { echo '[ctor]'; }
  function m($a, $b) { return [$a, $b]; }
  static function s($a, $b) { return [$a, $b]; }
  function g($a, $b) { yield $a; yield $b; }
  static function sg($a, $b) { yield $a; }
  function __call($n, $a) { return ['__call', $n, $a]; }
  static function __callStatic($n, $a) { return ['__callStatic', $n, $a]; }
  private function pm($a, $b) { return 'pm'; }
  function __destruct() { echo '[Kd]'; } }
abstract class AB { abstract function am($a, $b); static function mk() { return new class extends AB { function am($a, $b) { return [$a, $b]; } }; } }
interface IF1 { function im($a, $b); } class IM implements IF1 { function im($a, $b) { return [$a, $b]; } }
function t($l, $f) { echo "#$l "; try { $r = $f(); echo json_encode($r instanceof Traversable ? iterator_to_array($r, false) : $r); } catch (Throwable $e) { $tr = $e->getTrace(); echo get_class($e), ':', $e->getMessage(), '@', $e->getLine(), ' tr=', ($tr[0]['function'] ?? '-'), '/', json_encode(array_map(fn($x) => is_object($x) ? get_class($x) : $x, $tr[0]['args'] ?? [])), '/', count($tr); } echo "\n"; }
echo "#1 start\n";
function outer() { echo implode(',', iterator_to_array(gent(b: 1))); }
outer();
echo "#2 after\n";
