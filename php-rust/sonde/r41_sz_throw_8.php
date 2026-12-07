<?php
class L { static $log=[]; static $mode='throw'; static $n=0; }
function h($n,$s,$f,$l){ $bt=debug_backtrace(); $tag=$n.':'.substr($s,0,30).'@'.$l.'/'.($bt[1]['function']??'-'); L::$n++;
 switch(L::$mode){ case 'echo': echo "[$tag]"; return true; case 'false': L::$log[]=$tag; return false; case 'throw': throw new ErrorException($s,0,$n,$f,$l); }
 L::$log[]=$tag; return true; }
function t($l,$f){ L::$log=[]; L::$n=0; echo "#$l "; try{$r=json_encode($f());}catch(\Throwable $e){$r=get_class($e).': '.substr($e->getMessage(),0,40).' @'.$e->getLine().' '.($e->getTrace()[0]['function']??'-');} echo $r,' | ',implode(';',L::$log),"\n"; }
function tg($l,$f){ t($l, function() use($f){ $g=$f(); $out=[]; try { foreach($g as $k=>$v){ $out[]=[$k,$v]; } $out[]=['R',$g->getReturn()]; } catch(\Throwable $e){ $out[]=['X',get_class($e),substr($e->getMessage(),0,30),$e->getLine(),$e->getTrace()[0]['function']??'-']; } return $out; }); }
function w(){ return "5 apples"+1; }
function id($x){ return $x; }
set_error_handler('h');
function ti(int $x){ return $x; }
function tt(int $x, ?int $y=null){ try { return $x; } catch(Exception $e){ return 0; } }
function t2(int $x, int $y){ try { return $x+$y; } finally { } }
function tn(?int $a, int|string $b = 5, float ...$r){ try { return [$a,$b,$r]; } catch(Exception $e){ return 0; } }
#[\Deprecated("old")] function dep($x=1){ return $x; }
#[\Deprecated] function dept(int $x=1){ try { return $x; } catch(Exception $e){ return 0; } }
function cat($a,$b){ return json_encode([$a,$b]); }
class M { public $v=1; function __construct(int $x=0){ try { $this->v=$x; } catch(Exception $e){} }
  function im(int $x){ try { return $x; } catch(Exception $e){ return 0; } }
  static function sm(int $x){ return $x; }
  #[\Deprecated("m old")] function dm($x=1){ return $x; }
  #[\Deprecated("s old")] static function ds(int $x=1){ try { return $x; } finally {} }
  function __invoke(int $x){ try { return $x; } catch(Exception $e){ return 0; } }
  function __get($n){ return tt(1.5); } }
$GLOBALS['cl'] = function(int $x){ try { return $x; } catch(Exception $e){ return 0; } };
$GLOBALS['dc'] = #[\Deprecated("c old")] function($x=1){ return $x; };
function c1(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; echo json_encode($a['k']); return 1; }
function c2(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { return null; } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22).'@'.$e->getLine(); } }
function c3(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { $x = (new M($m(cat($m->zz, $m->zz))))->v; echo 'k'; return $x; } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22); } finally { echo '[f]'; } }
function c4(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { return "5 a"+1; } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22).'@'.$e->getLine(); } }
function c5(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; $x = t2(tt($GLOBALS['dc']("5 a"+1)), tn(b: null, a: $d)); return [$x, tt("8 x")]; }
function c6(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { $x = (new M("<{$m->im(2.5)}>"))->v; echo 'k'; return $x; } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22); } finally { echo '[f]'; } }
function c7(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { return $m->dm(call_user_func('tt', tt(1.5))); } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22).'@'.$e->getLine(); } }
function c8(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; return $u2; }
function c9(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { return 1.5; } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22).'@'.$e->getLine(); } }
function c10(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; foreach([1.5] as $v){ try { $z = $m->im(1.5); } catch(ErrorException $e){ echo 'c'; } } return $v; }
function c11(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { return tt(tn(b: $m("5 a"+1), a: $u2)); } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22).'@'.$e->getLine(); } }
function c12(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { return $u2; } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22).'@'.$e->getLine(); } }
function c13(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { $x = "<{$m->im($o->np)}>"; echo 'k'; return $x; } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22); } finally { echo '[f]'; } }
function c14(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; return cat(1.5, M::ds([$d, "8 x"])); }
function c15(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; return array_map('tt', [$m->zz]); }
function c16(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; foreach(["8 x"] as $v){ try { $z = "5 a"+1; } catch(ErrorException $e){ echo 'c'; } } return $v; }
function c17(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { return tt($u); } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22).'@'.$e->getLine(); } }
function c18(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; return dep($u2); }
function c19(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; $x = tn((new M($m->im($d)))->v, $u, tn(array_map('tt', ["8 x"]), $u, '7')); return [$x, tn(b: cat($a['k'], "5 a"+1), a: '7')]; }
function c20(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { $x = (new M("5 a"+1))->v; echo 'k'; return $x; } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22); } finally { echo '[f]'; } }
function c21(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { $x = array_map('tt', [$m($u)]); echo 'k'; return $x; } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22); } finally { echo '[f]'; } }
function c22(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { $x = tt(x: dep($a['k'])); echo 'k'; return $x; } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22); } finally { echo '[f]'; } }
function c23(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { $x = dept(tt(x: 1.5)); echo 'k'; return $x; } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22); } finally { echo '[f]'; } }
function c24(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { $x = $o->np; echo 'k'; return $x; } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22); } finally { echo '[f]'; } }
function c25(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; $x = call_user_func('tt', $a['k']); return [$x, M::ds("8 x")]; }
function c26(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { $x = $m->dm(dept('7')); echo 'k'; return $x; } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22); } finally { echo '[f]'; } }
function c27(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; echo json_encode("<{$m->im($u)}>"); return 1; }
function c28(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; return dep("8 x"); }
function c29(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { return dep(array_map('tt', [tt($u, $u)])); } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22).'@'.$e->getLine(); } }
function c30(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { return $u; } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22).'@'.$e->getLine(); } }
function c31(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; return call_user_func('tt', dep(M::sm(null))); }
function c32(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; return $a['k']; }
function c33(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; return "<{$m->im($a['k'])}>"; }
function c34(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; echo json_encode($m->im(2.5)); return 1; }
function c35(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; return tt(x: M::sm($m->zz)); }
function c36(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; foreach([tt(x: array_map('tt', [t2($u, $m->zz)]))] as $v){ try { $z = call_user_func('tt', $m->zz); } catch(ErrorException $e){ echo 'c'; } } return $v; }
function c37(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { return t2($u, "8 x"); } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22).'@'.$e->getLine(); } }
function c38(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; echo json_encode($GLOBALS['dc'](@tt(['7', $d]))); return 1; }
function c39(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { $x = (new M(t2($d, usort($ar, fn(int $p, int $q)=>dep($p<=>$q)))))->v; echo 'k'; return $x; } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22); } finally { echo '[f]'; } }
function c40(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; echo json_encode(dep(ti("5 a"+1))); return 1; }
t(1, 'c1');
t(2, 'c2');
t(3, 'c3');
t(4, 'c4');
t(5, 'c5');
t(6, 'c6');
t(7, 'c7');
t(8, 'c8');
t(9, 'c9');
t(10, 'c10');
t(11, 'c11');
t(12, 'c12');
t(13, 'c13');
t(14, 'c14');
t(15, 'c15');
t(16, 'c16');
t(17, 'c17');
t(18, 'c18');
t(19, 'c19');
t(20, 'c20');
t(21, 'c21');
t(22, 'c22');
t(23, 'c23');
t(24, 'c24');
t(25, 'c25');
t(26, 'c26');
t(27, 'c27');
t(28, 'c28');
t(29, 'c29');
t(30, 'c30');
t(31, 'c31');
t(32, 'c32');
t(33, 'c33');
t(34, 'c34');
t(35, 'c35');
t(36, 'c36');
t(37, 'c37');
t(38, 'c38');
t(39, 'c39');
t(40, 'c40');
