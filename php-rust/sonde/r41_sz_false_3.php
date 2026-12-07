<?php
class L { static $log=[]; static $mode='false'; static $n=0; }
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
function c1(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; return usort($ar, fn(int $p, int $q)=>dep($p<=>$q)); }
function c2(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; foreach([$a['k']] as $v){ try { $z = (new M(tn(2.5, "5 a"+1, '7')))->v; } catch(ErrorException $e){ echo 'c'; } } return $v; }
function c3(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { return "5 a"+1; } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22).'@'.$e->getLine(); } }
function c4(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; return 2.5; }
function c5(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; return $GLOBALS['cl']("8 x"); }
function c6(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; return $a['k']; }
function c7(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; echo json_encode(t2($m($u), $GLOBALS['dc']($m->im($m->zz)))); return 1; }
function c8(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { return null; } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22).'@'.$e->getLine(); } }
function c9(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; return $o->np; }
function c10(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; return '7'; }
function c11(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { return array_map('tt', [tt(x: [$o->np, $u2])]); } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22).'@'.$e->getLine(); } }
function c12(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; echo json_encode($u2); return 1; }
function c13(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { return $GLOBALS['dc'](call_user_func('tt', tt('7'))); } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22).'@'.$e->getLine(); } }
function c14(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; foreach([tn(b: t2($m->dm(null), (new M(1.5))->v), a: $m->im(null))] as $v){ try { $z = $m->dm($u); } catch(ErrorException $e){ echo 'c'; } } return $v; }
function c15(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; echo json_encode(tt(x: $u2)); return 1; }
function c16(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; return M::ds(tn(b: [null, $d], a: tt('7'))); }
function c17(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; foreach([null] as $v){ try { $z = @tt(tt($o->np, $d)); } catch(ErrorException $e){ echo 'c'; } } return $v; }
function c18(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { $x = $d; echo 'k'; return $x; } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22); } finally { echo '[f]'; } }
function c19(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { return "5 a"+1; } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22).'@'.$e->getLine(); } }
function c20(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { $x = M::ds($u); echo 'k'; return $x; } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22); } finally { echo '[f]'; } }
function c21(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { $x = $GLOBALS['dc']($o->np); echo 'k'; return $x; } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22); } finally { echo '[f]'; } }
function c22(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; foreach([dep(null)] as $v){ try { $z = array_map('tt', [1.5]); } catch(ErrorException $e){ echo 'c'; } } return $v; }
function c23(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { return (new M('7'))->v; } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22).'@'.$e->getLine(); } }
function c24(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; return [$m->im($m->dm($o->np)), tn($o->np, [1.5, $d], $m->dm($d))]; }
function c25(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; return $u; }
function c26(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { $x = call_user_func('tt', 1.5); echo 'k'; return $x; } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22); } finally { echo '[f]'; } }
function c27(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { $x = $m->im($m->dm(ti($d))); echo 'k'; return $x; } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22); } finally { echo '[f]'; } }
function c28(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { return $a['k']; } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22).'@'.$e->getLine(); } }
function c29(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { return tt(tt("<{$m->im($d)}>")); } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22).'@'.$e->getLine(); } }
function c30(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; $x = "8 x"; return [$x, t2($GLOBALS['dc']($m->zz), [$u, 1.5])]; }
function c31(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; $x = $m->zz; return [$x, $u2]; }
function c32(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; return $m->zz; }
function c33(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; echo json_encode(tt($m("<{$m->im(1.5)}>"))); return 1; }
function c34(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { return $m->zz; } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22).'@'.$e->getLine(); } }
function c35(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; return ti($m->im($GLOBALS['dc']($d))); }
function c36(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; echo json_encode(1.5); return 1; }
function c37(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { return M::ds(null); } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22).'@'.$e->getLine(); } }
function c38(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { return 1.5; } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22).'@'.$e->getLine(); } }
function c39(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; try { return ti("<{$m->im($m->zz)}>"); } catch(ErrorException $e){ return 'C:'.substr($e->getMessage(),0,22).'@'.$e->getLine(); } }
function c40(){ $d=1; $a=[]; $o=new stdClass; $m=new M; $ar=[3,1,2]; $x = [cat($m($u), $a['k']), $m->zz]; return [$x, 2.5]; }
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
