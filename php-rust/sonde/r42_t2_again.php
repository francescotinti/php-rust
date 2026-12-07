<?php
class L { static $mode='again'; static $g=null; static $depth=0; }
class D { public $n; function __construct($n){ $this->n=$n; } function __destruct(){ echo "[d{$this->n}]"; } }
function h($n,$s,$f,$l){ $bt=debug_backtrace(); echo '[', substr($s,0,22), '@', $l, '/', $bt[1]['function'] ?? '-', ']';
  if(L::$depth++ > 0){ L::$depth--; return true; }
  try { switch(L::$mode){
    case 'throw': throw new ErrorException($s,0,$n,$f,$l);
    case 'false': return false;
    case 'cur': echo 'cur=', json_encode(L::$g->current()), 'v=', json_encode(L::$g->valid()), 'k=', json_encode(L::$g->key()); return true;
    case 'next': try { L::$g->next(); echo 'nx-ok'; } catch(Throwable $e){ echo 'nx:', get_class($e), ':', $e->getMessage(); } return true;
    case 'send': try { echo 'sd=', json_encode(L::$g->send('S')); } catch(Throwable $e){ echo 'sd:', get_class($e), ':', $e->getMessage(); } return true;
    case 'kill': L::$g=null; return true;
    case 'again': foreach(g3() as $x){ echo 'ag', json_encode($x); } return true;
    case 'other': foreach(gz() as $x){ echo 'ot', json_encode($x); } return true;
    case 'ret': try { echo 'gr=', json_encode(L::$g->getReturn()); } catch(Throwable $e){ echo 'gr:', get_class($e); } return true;
  } return true; } finally { L::$depth--; } }
if(L::$mode!=='none') set_error_handler('h');
function gz(){ yield 'z1'; yield 'z2'; }
function g1(){ try { yield $u; yield 2; } finally { echo '[fin]'; } }
function g2(){ try { yield $u; yield 2; } catch(ErrorException $e){ echo '[c]'; yield 'c'; } }
function g3(){ yield $u; yield 2; }
function g4(){ try { $x = yield $u; echo '[x=', json_encode($x), ']'; yield 3; } finally { echo '[fin]'; } }
function g5(){ try { yield $k => $v; yield 2; } finally { echo '[fin]'; } }
function &g6(){ try { yield $u; yield $u; } finally { echo '[fin]'; } }
class C { public $p=7; function g7(){ try { yield $u; yield $this->p; } finally { echo '[fin]'; } } static function g7s(){ $d=new D('s'); yield $u; yield 2; } }
function g7(){ return (new C)->g7(); }
function g8(){ try { yield 1; yield $u; yield 3; } finally { echo '[fin]'; } }
function g9(){ try { $r = yield from g1(); yield 'o'.$r; } finally { echo '[ofin]'; } }
function g10(){ $d=new D(1); yield $u; yield 2; }
function g11(){ try { for($i=0;$i<3;$i++){ yield $u; } } finally { echo '[fin]'; } }
function g12(){ foreach(['a','b'] as $a){ try { yield $a => $u; } catch(ErrorException $e){ echo '[c]'; } } yield 'end'; }
function g13(){ try { return yield $u; } finally { echo '[fin]'; } }
function g14(){ try { yield $u => 1; yield 2; } finally { echo '[fin]'; } }
function g15(){ $f = static function(){ $d=new D(5); try { yield $u; } finally { echo '[sfin]'; } yield 9; }; yield from $f(); yield 10; }
function g16(){ return C::g7s(); }
function g17(){ yield from g3(); yield from g8(); }
function g18(){ try { yield $u; } finally { echo '[fin]'; yield 'infin'; } }
function d1($g){ foreach($g as $k=>$v){ echo json_encode([$k,$v]); } }
function d2($g){ try { foreach($g as $k=>$v){ echo json_encode([$k,$v]); } } catch(Throwable $e){ echo 'X', get_class($e), '@', $e->getLine(), '/', $e->getTrace()[0]['function'] ?? '-'; } }
function d3($g){ try { echo json_encode([$g->valid(), $g->key(), $g->current()]); $g->next(); echo json_encode([$g->valid(), $g->key(), $g->current()]); echo json_encode($g->send('s')); echo json_encode($g->valid()); } catch(Throwable $e){ echo 'X', get_class($e); } }
function d4($g){ try { echo json_encode(iterator_to_array($g, false)); } catch(Throwable $e){ echo 'X', get_class($e); } }
function d5($g){ $o=(function() use ($g){ try { yield 'a'; yield from $g; yield 'b'; } catch(Throwable $e){ echo 'OX'; yield 'oc'; } finally { echo '[dfin]'; } })(); foreach($o as $k=>$v){ echo json_encode($v); } }
function d6($g){ try { $g->current(); } catch(Throwable $e){ echo 'X1'; } try { echo json_encode([$g->valid(), $g->key(), $g->current()]); $g->next(); echo json_encode([$g->valid(), $g->current()]); } catch(Throwable $e){ echo 'X2', get_class($e), ':', $e->getMessage(); } }
$i=0;
foreach(['d1','d2','d3','d4','d5','d6'] as $d) foreach(['g1','g2','g3','g4','g5','g6','g7','g8','g9','g10','g11','g12','g13','g14','g15','g16','g17','g18'] as $f){
  echo '#',++$i," $d $f "; L::$g=$f();
  try { $d(L::$g); } catch(Throwable $e){ echo 'TOP', get_class($e), '@', $e->getLine(); }
  try { echo ' | ', L::$g ? json_encode(L::$g->valid()) : 'gone'; } catch(Throwable $e){ echo 'V', get_class($e); }
  L::$g=null; echo "\n"; }
