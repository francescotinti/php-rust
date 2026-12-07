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
function c1(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; echo json_encode(dep(call_user_func('tt', tn(b: $d, a: 1.5)))); return 1; }
function c2(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { $x = $u2; echo 'k'; return $x; } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22); } finally { echo '[f]'; } }
function c3(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; foreach([tt(x: tt(x: $GLOBALS['cl']($o->np)))] as $v){ try { $z = (new M(1.5))->v; } catch(ErrorException $e){ echo 'c'; } } return $v; }
function c4(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; $x = $m(tn(usort($ar, fn(int $p, int $q)=>dep($p<=>$q)), tt(x: $m->zz), M::sm($u2))); return [$x, tt($m->im($u), cat($d, '7'))]; }
function c5(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { return array_map('tt', [tt(cat(1.5, 2.5), tt(x: 2.5))]); } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22).'@'.$e->getLine(); } }
function c6(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; $x = $m->zz; return [$x, tn(b: [$a['k'], null], a: '7')]; }
function c7(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { $x = $m->zz; echo 'k'; return $x; } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22); } finally { echo '[f]'; } }
function c8(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { return tt(x: $d); } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22).'@'.$e->getLine(); } }
function c9(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; return $o->np; }
function c10(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; return $m(cat($a['k'], call_user_func('tt', $m->zz))); }
function c11(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { return $m->dm(tn($u, $u, "<{$m->im($o->np)}>")); } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22).'@'.$e->getLine(); } }
function c12(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { $x = array_map('tt', [1.5]); echo 'k'; return $x; } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22); } finally { echo '[f]'; } }
function c13(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; return null; }
function c14(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; foreach([[$u2, $a['k']]] as $v){ try { $z = M::sm((new M("8 x"))->v); } catch(ErrorException $e){ echo 'c'; } } return $v; }
function c15(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; foreach([$m->zz] as $v){ try { $z = array_map('tt', [cat(2.5, 1.5)]); } catch(ErrorException $e){ echo 'c'; } } return $v; }
function c16(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { return 2.5; } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22).'@'.$e->getLine(); } }
function c17(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { $x = '7'; echo 'k'; return $x; } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22); } finally { echo '[f]'; } }
function c18(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; return @tt(null); }
function c19(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { return "8 x"; } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22).'@'.$e->getLine(); } }
function c20(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; return call_user_func('tt', $u2); }
function c21(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; $x = $GLOBALS['cl'](2.5); return [$x, M::sm(ti('7'))]; }
function c22(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; return $o->np; }
function c23(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; return $a['k']; }
function c24(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; $x = @tt(tn(b: $GLOBALS['dc']($a['k']), a: "<{$m->im('7')}>")); return [$x, cat(call_user_func('tt', 1.5), (new M($a['k']))->v)]; }
function c25(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; $x = tn("8 x", $o->np, cat($u2, $d)); return [$x, 1.5]; }
function c26(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; $x = tt($u); return [$x, "<{$m->im($m->zz)}>"]; }
function c27(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { return $u; } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22).'@'.$e->getLine(); } }
function c28(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; foreach([tn(b: tn(tn(b: 1.5, a: 2.5), null, $m->dm("5 a"+1)), a: $m->dm("5 a"+1))] as $v){ try { $z = $o->np; } catch(ErrorException $e){ echo 'c'; } } return $v; }
function c29(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; return "5 a"+1; }
function c30(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; foreach([t2(ti("5 a"+1), $u)] as $v){ try { $z = cat($a['k'], $m->im('7')); } catch(ErrorException $e){ echo 'c'; } } return $v; }
function c31(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { $x = "<{$m->im('7')}>"; echo 'k'; return $x; } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22); } finally { echo '[f]'; } }
function c32(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; return $u; }
function c33(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; echo json_encode(array_map('tt', [tn(b: ti("8 x"), a: '7')])); return 1; }
function c34(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { return [@tt(null), cat(dep($m->zz), call_user_func('tt', $u2))]; } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22).'@'.$e->getLine(); } }
function c35(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; $x = M::sm($d); return [$x, t2($m->im('7'), $m->im($u2))]; }
function c36(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; return $GLOBALS['dc'](tt($u)); }
function c37(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; $x = tn(ti($GLOBALS['cl']($d)), $u, cat($m->zz, $GLOBALS['cl']($a['k']))); return [$x, ti($o->np)]; }
function c38(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { return call_user_func('tt', [tt($a['k']), 2.5]); } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22).'@'.$e->getLine(); } }
function c39(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { return tn(b: "8 x", a: @tt(tt($u2, $m->zz))); } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22).'@'.$e->getLine(); } }
function c40(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { return $u; } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22).'@'.$e->getLine(); } }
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
