<?php
class L { static $log=[]; static $mode='echo'; static $n=0; }
function h($n,$s,$f,$l){ $bt=debug_backtrace(); $tag=$n.':'.substr($s,0,30).'@'.$l.'/'.($bt[1]['function']??'-'); L::$n++;
 switch(L::$mode){ case 'echo': echo "[$tag]"; return true; case 'false': L::$log[]=$tag; return false; case 'throw': throw new ErrorException($s,0,$n,$f,$l); }
 L::$log[]=$tag; return true; }
function t($l,$f){ L::$log=[]; L::$n=0; echo "#$l "; try{$r=json_encode($f());}catch(\Throwable $e){$r=get_class($e).': '.substr($e->getMessage(),0,40).' @'.$e->getLine().' '.($e->getTrace()[0]['function']??'-');} echo $r,' | ',implode(';',L::$log),"\n"; }
function tg($l,$f){ t($l, function() use($f){ $g=$f(); $out=[]; try { foreach($g as $k=>$v){ $out[]=[$k,$v]; } $out[]=['R',$g->getReturn()]; } catch(\Throwable $e){ $out[]=['X',get_class($e),substr($e->getMessage(),0,30),$e->getLine(),$e->getTrace()[0]['function']??'-']; } return $out; }); }
function w(){ return "5 apples"+1; }
function id($x){ return $x; }
set_error_handler('h');
function ti(int $x){ return $x; }
function tt(int $x){ try { return $x; } catch(Exception $e){ return 0; } }
#[\Deprecated("old")] function dep($x=1){ return $x; }
function cat($a,$b){ return json_encode([$a,$b]); }
function tw(){ try { return "7 z"+1; } catch(LogicException $e){ return 0; } }
function c1(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { $x3 = "5 a"+1; $x4 = id(cat(dep($o->np), id($u))); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; if ("5 a"+1) { yield id(cat(tw() . tt(2.5), dep($$n))); } } echo 'e7'; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } yield ti(1.5); echo 'e9'; yield 0; }
function c2(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; $x2 = cat(id(cat($u ?? 3, 'lit')), dep(cat("5 a"+1, tt(2.5)))); echo 'e3'; yield $$n => $o->np; yield 0; }
function c3(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $y1 = yield cat(tw(), $o->np); yield [$u, tw()]; yield 0; }
function c4(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield cat([$u ?? 3, dep()], id($u ?? 3)) => "5 a"+1; $y2 = yield tt($u ?? 3); try { yield "5 a"+1; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } foreach([1,2] as $i){ $y6 = yield id($u); } yield 0; }
function c5(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo 'e2'; echo 'e3'; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } try { echo 'e5'; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]'; try { $y7 = yield 'lit'; try { yield dep(id($u ?? 3) . $u); $y10 = yield "5 a"+1; } finally { echo '[f8]';  } } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f6]'; try { yield tt(2.5); } finally { echo '[f11]';  } } } yield 0; }
function c6(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield $a['k']; try { try { return $u ?? 3; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f2]';  } $x5 = tt(2.5); yield 0; }
function c7(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; yield tt(2.5) . [dep(), id(ti(1.5))]; return tt(2.5); yield 0; }
function c8(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = $u; try { try { yield id((string)$u . dep() . cat(w(), dep())); try { $x6 = cat($u, w()); return "5 a"+1; } finally { echo '[f5]';  } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; echo 'e8'; } finally { echo '[f3]';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c9(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; echo 'e2'; yield 0; }
function c10(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $y1 = yield $d; if (id($$n . $u)) { try { echo 'e4'; echo 'e5'; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } } try { echo 'e7'; } finally { echo '[f6]'; try { $y9 = yield dep((string)$u); yield id(dep("5 a"+1)); } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']';  } } yield 0; }
function c11(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $y1 = yield tt($d); $x2 = (string)$u; yield $u ?? 3 => $u; yield 0; }
function c12(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo 'e2'; return dep(); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } foreach([1,2] as $i){ $x5 = [id(w()), id((string)$u)] . $o->np; } try { echo 'e7'; } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']'; try { return tt(2.5); foreach([1,2] as $i){ $x11 = cat([tt($o->np), $u], $d); } } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f8]';  } } yield 0; }
function c13(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; yield $d; yield dep($u); try { if (cat($u ?? 3, tt(2.5))) { try { yield 'lit'; yield (string)$u; } finally { echo '[f6]';  } } } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]'; yield dep('lit'); } yield 0; }
function c14(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { try { $x4 = $u; $x5 = dep(); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; $x6 = tt($$n); } try { $y8 = yield id($o->np) . $o->np; yield tt(2.5) => [cat(dep(), $o->np), tt(2.5) . 'lit']; } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']'; return [id([$u, $a['k']]), tw()]; } } finally { echo '[f2]'; try { $x12 = $a['k']; } catch(ErrorException $e){ echo '[c11:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f11]';  } } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; try { return dep(ti(1.5) . $u); } catch(ErrorException $e){ echo '[c13:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f13]';  } } finally { echo '[f1]';  } yield ti(1.5) . ti(1.5); yield $d; yield 0; }
function c15(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = $$n . $a['k']; try { try { echo 'e4'; try { $x6 = id(cat('lit', ti(1.5))); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } yield cat(w(), w()) => id($u); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } yield 0; }
function c16(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if (dep()) { try { echo 'e3'; try { yield tt(tw()); } finally { echo '[f4]';  } } finally { echo '[f2]';  } } return [cat($o->np, $u), w()] . id(cat(ti(1.5), $u ?? 3)); yield w() . $a['k']; try { yield $u => dep(); return tt((string)$u); } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']'; try { try { yield $u ?? 3 . $a['k']; yield dep($o->np); } catch(ErrorException $e){ echo '[c12:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f12]';  } try { echo 'e16'; } finally { echo '[f15]';  } } catch(ErrorException $e){ echo '[c11:', substr($e->getMessage(),0,14), ']'; yield tt(tt($u)) . tt(tw() . tw()); } } yield 0; }
function c17(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return cat(['lit', ti(1.5)] . id(w()), $u); if (ti(1.5)) { $x3 = id(tt([$$n, $o->np])); } yield 0; }
function c18(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if ($$n . dep($u ?? 3)) { $x2 = dep(id(tw())); } return dep(ti(1.5) . $a['k']); yield 0; }
function c19(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield $$n => $u . ti(1.5); yield $d; yield 0; }
function c20(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield dep([dep(), (string)$u]) => $u; yield id("5 a"+1); echo 'e3'; yield 0; }
function c21(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; try { $x3 = cat(w(), $u) . $u; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } echo 'e4'; yield 0; }
function c22(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; foreach([1,2] as $i){ yield tt(dep($u ?? 3)); } yield 0; }
function c23(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if (dep(id((string)$u))) { foreach([1,2] as $i){ echo 'e3'; } } echo 'e4'; yield 0; }
function c24(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = $u; try { if (id(dep(dep()))) { return id((string)$u); } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c25(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = tt(2.5) . cat($u, $$n); yield tt(cat($u ?? 3, ti(1.5))); try { if (cat(cat($$n, $u ?? 3), $$n)) { return dep(); } foreach([1,2] as $i){ yield id(tt([$u, "5 a"+1])); } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c26(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { return $u . dep(w()); $x3 = "5 a"+1; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; $y4 = yield 'lit'; } return cat(dep($d) . $u . ti(1.5), w()); foreach([1,2] as $i){ return [w(), cat(tt(2.5), 'lit')]; } yield 0; }
function c27(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield cat("5 a"+1, [cat('lit', tw()), $u]); if (id([$$n, $u])) { yield $u . $u; } try { $x5 = (string)$u; } finally { echo '[f4]';  } return id("5 a"+1); yield 0; }
function c28(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield cat('lit', dep($d)) . id(id('lit')); try { $x3 = tt(2.5); try { $y5 = yield $o->np; echo 'e6'; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; try { try { $x9 = w(); } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f8]';  } } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } } yield 0; }
function c29(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; return dep(id(cat($$n, tw()))); yield 0; }
function c30(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { return id($u); try { $y5 = yield $u; $x6 = id(cat($u ?? 3, 'lit')); } finally { echo '[f4]';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; if ($d) { return (string)$u; } } finally { echo '[f2]';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } try { try { try { $x12 = [[$$n, dep($$n)], [[tt(2.5), tt(2.5)], $d . ti(1.5)]]; return tt(2.5); } finally { echo '[f11]';  } echo 'e14'; } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']'; return $u; } return 'lit'; } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c31(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo 'e2'; try { yield dep() => $u; try { return $u ?? 3; } finally { echo '[f5]'; yield $a['k']; } } finally { echo '[f3]'; return [dep($u), $o->np]; } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } try { try { echo 'e11'; foreach([1,2] as $i){ $x13 = 'lit'; } } finally { echo '[f10]';  } } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f9]';  } yield 0; }
function c32(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield $o->np; $y2 = yield $o->np; yield 0; }
function c33(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { yield dep($u) . [(string)$u, $d] => [id(w()), cat($$n, $d)]; $x3 = $u; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } try { echo 'e5'; foreach([1,2] as $i){ return 'lit'; } } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]';  } yield 0; }
function c34(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if ($u ?? 3) { return dep(id($u)); } try { try { $x5 = tw(); echo 'e6'; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } $x7 = dep(); yield 0; }
function c35(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = $u; echo 'e2'; $x3 = "5 a"+1; try { return (string)$u; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; if (cat($u, $u . "5 a"+1)) { $y7 = yield dep(id($a['k'])); } } yield 0; }
function c36(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; try { try { return $o->np; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } $x5 = [tw(), [$u, w()] . dep()]; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c37(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield "5 a"+1; $x2 = ti(1.5); yield 0; }
function c38(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if ((string)$u) { try { yield id($u ?? 3); try { yield 'lit'; $x6 = (string)$u; } finally { echo '[f4]';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; yield $d; } } $x8 = [$u, tt(tt($u ?? 3))]; yield 0; }
function c39(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { yield $d => tw() . id($u); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; yield [id($$n), $u ?? 3] => $a['k']; } finally { echo '[f1]';  } return tt(2.5); return dep(); yield 0; }
function c40(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo 'e2'; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; return dep(dep((string)$u)); } echo 'e4'; yield 0; }
tg(1, 'c1');
tg(2, 'c2');
tg(3, 'c3');
tg(4, 'c4');
tg(5, 'c5');
tg(6, 'c6');
tg(7, 'c7');
tg(8, 'c8');
tg(9, 'c9');
tg(10, 'c10');
tg(11, 'c11');
tg(12, 'c12');
tg(13, 'c13');
tg(14, 'c14');
tg(15, 'c15');
tg(16, 'c16');
tg(17, 'c17');
tg(18, 'c18');
tg(19, 'c19');
tg(20, 'c20');
tg(21, 'c21');
tg(22, 'c22');
tg(23, 'c23');
tg(24, 'c24');
tg(25, 'c25');
tg(26, 'c26');
tg(27, 'c27');
tg(28, 'c28');
tg(29, 'c29');
tg(30, 'c30');
tg(31, 'c31');
tg(32, 'c32');
tg(33, 'c33');
tg(34, 'c34');
tg(35, 'c35');
tg(36, 'c36');
tg(37, 'c37');
tg(38, 'c38');
tg(39, 'c39');
tg(40, 'c40');
