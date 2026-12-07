<?php
class L { static $log=[]; static $mode='log'; static $n=0; }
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
function c1(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { return ti($GLOBALS['dc'](tt(x: 2.5))); } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22).'@'.$e->getLine(); } }
function c2(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { return '7'; } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22).'@'.$e->getLine(); } }
function c3(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; return 2.5; }
function c4(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { $x = $GLOBALS['cl']($a['k']); echo 'k'; return $x; } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22); } finally { echo '[f]'; } }
function c5(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; return cat(M::sm($GLOBALS['cl'](2.5)), M::ds(@tt("5 a"+1))); }
function c6(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; foreach(["8 x"] as $v){ try { $z = $a['k']; } catch(ErrorException $e){ echo 'c'; } } return $v; }
function c7(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { return array_map('tt', [1.5]); } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22).'@'.$e->getLine(); } }
function c8(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; foreach([tt($d, tt(x: array_map('tt', [$o->np])))] as $v){ try { $z = @tt(usort($ar, fn(int $p, int $q)=>dep($p<=>$q))); } catch(ErrorException $e){ echo 'c'; } } return $v; }
function c9(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { $x = [$u, $GLOBALS['dc'](ti($u2))]; echo 'k'; return $x; } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22); } finally { echo '[f]'; } }
function c10(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; foreach([$GLOBALS['cl'](tt(x: tt($o->np, "5 a"+1)))] as $v){ try { $z = $d; } catch(ErrorException $e){ echo 'c'; } } return $v; }
function c11(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { return "8 x"; } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22).'@'.$e->getLine(); } }
function c12(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { return usort($ar, fn(int $p, int $q)=>dep($p<=>$q)); } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22).'@'.$e->getLine(); } }
function c13(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; return null; }
function c14(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; foreach([$GLOBALS['dc'](t2(tt(x: $d), '7'))] as $v){ try { $z = array_map('tt', [cat($d, $u)]); } catch(ErrorException $e){ echo 'c'; } } return $v; }
function c15(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; return $m($a['k']); }
function c16(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; return usort($ar, fn(int $p, int $q)=>dep($p<=>$q)); }
function c17(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; $x = $m(cat((new M($u2))->v, $u)); return [$x, "5 a"+1]; }
function c18(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; $x = ti($o->np); return [$x, $m->im(tt('7', $d))]; }
function c19(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; return usort($ar, fn(int $p, int $q)=>dep($p<=>$q)); }
function c20(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; $x = @tt(M::sm("8 x")); return [$x, dep($m->zz)]; }
function c21(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { return tt(x: tt(M::sm($u2))); } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22).'@'.$e->getLine(); } }
function c22(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; return @tt(call_user_func('tt', $d)); }
function c23(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; foreach([$u] as $v){ try { $z = tt($GLOBALS['cl']($m->zz), [$u2, "5 a"+1]); } catch(ErrorException $e){ echo 'c'; } } return $v; }
function c24(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; return $m(array_map('tt', [tt(2.5)])); }
function c25(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; $x = (new M(M::sm($m->im($u))))->v; return [$x, t2($o->np, $m->zz)]; }
function c26(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; return 1.5; }
function c27(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { return null; } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22).'@'.$e->getLine(); } }
function c28(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; $x = $d; return [$x, $d]; }
function c29(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; return $u2; }
function c30(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; echo json_encode(t2(cat(dept($a['k']), $GLOBALS['dc']($u2)), M::sm(null))); return 1; }
function c31(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; foreach([tt((new M("8 x"))->v)] as $v){ try { $z = dep(array_map('tt', ["8 x"])); } catch(ErrorException $e){ echo 'c'; } } return $v; }
function c32(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; foreach([[tn($u, cat($a['k'], $m->zz), tt(x: $a['k'])), dept('7')]] as $v){ try { $z = tt(x: usort($ar, fn(int $p, int $q)=>dep($p<=>$q))); } catch(ErrorException $e){ echo 'c'; } } return $v; }
function c33(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; foreach([dept(t2(M::ds("8 x"), $u))] as $v){ try { $z = tn(b: cat($m->zz, 1.5), a: cat(null, $a['k'])); } catch(ErrorException $e){ echo 'c'; } } return $v; }
function c34(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { $x = 2.5; echo 'k'; return $x; } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22); } finally { echo '[f]'; } }
function c35(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; foreach([array_map('tt', [usort($ar, fn(int $p, int $q)=>dep($p<=>$q))])] as $v){ try { $z = cat(ti($o->np), tn(b: $a['k'], a: "8 x")); } catch(ErrorException $e){ echo 'c'; } } return $v; }
function c36(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; return tt("8 x", $u2); }
function c37(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { $x = $GLOBALS['cl']($d); echo 'k'; return $x; } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22); } finally { echo '[f]'; } }
function c38(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { return $m->zz; } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22).'@'.$e->getLine(); } }
function c39(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; echo json_encode(dept(@tt($u2))); return 1; }
function c40(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; return 1.5; }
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
