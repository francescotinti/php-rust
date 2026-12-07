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
function tt(int $x){ try { return $x; } catch(Exception $e){ return 0; } }
#[\Deprecated("old")] function dep($x=1){ return $x; }
function cat($a,$b){ return json_encode([$a,$b]); }
function tw(){ try { return "7 z"+1; } catch(LogicException $e){ return 0; } }
function c1(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = dep(tw()); yield [['lit', $d] . $u, dep("5 a"+1) . id(ti(1.5))]; yield 0; }
function c2(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if ($u ?? 3) { $x2 = ti(1.5); } $x3 = $d; return $u ?? 3; yield 0; }
function c3(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return tt(2.5); $x2 = $d; yield 0; }
function c4(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield id($d) => dep([(string)$u, $u ?? 3]); $y2 = yield (string)$u; $x3 = "5 a"+1; yield 0; }
function c5(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = cat($$n, $u); if ($u) { yield id('lit' . $$n) => $d . id("5 a"+1); } foreach([1,2] as $i){ $x5 = tt(2.5); } yield 0; }
function c6(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $y2 = yield $a['k']; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } $x3 = id(ti(1.5)); yield 0; }
function c7(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = id($d); $x2 = tt(dep()); $x3 = $o->np; echo 'e4'; yield 0; }
function c8(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return w(); $x2 = cat(dep(), tw()); yield 0; }
function c9(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { return $d; $x3 = dep($$n); } finally { echo '[f1]';  } if (dep() . [$a['k'], (string)$u]) { yield [$u ?? 3, $u]; } try { try { echo 'e8'; } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']'; if ($u) { $y10 = yield tt(2.5); } } finally { echo '[f7]';  } return [$o->np . $$n . tw(), $u]; } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']'; $x12 = ti(1.5); } yield 0; }
function c10(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ foreach([1,2] as $i){ $x3 = id(id([$d, (string)$u])); } } try { yield id(ti(1.5) . ti(1.5)) => 'lit'; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]';  } yield 0; }
function c11(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = $o->np; echo 'e2'; yield 0; }
function c12(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return $d; $y2 = yield "5 a"+1; $x3 = $u; if (tw()) { return w(); } yield 0; }
function c13(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if ($$n) { $x2 = tw(); } $x3 = $$n; return $u; yield $d; yield 0; }
function c14(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield tw(); echo 'e2'; $x3 = cat(tt(2.5) . w(), [$o->np, $a['k']] . "5 a"+1); echo 'e4'; yield 0; }
function c15(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; try { $x3 = $o->np; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; $x4 = [tw(), [w(), w() . w()]]; } yield 0; }
function c16(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; try { try { return $a['k']; return w(); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; echo 'e6'; } finally { echo '[f3]';  } } finally { echo '[f2]';  } return dep(dep()); $x8 = cat((string)$u, id(w())); yield 0; }
function c17(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return [id($$n), cat($o->np, $u ?? 3)] . ti(1.5); $x2 = [(string)$u, cat(tt(dep()), cat($u ?? 3, ti(1.5)))]; foreach([1,2] as $i){ echo 'e4'; } yield 0; }
function c18(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { return ["5 a"+1, id(cat($u, (string)$u))]; } finally { echo '[f2]';  } $y4 = yield id([$u, $o->np]); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; try { $x6 = $u; echo 'e7'; } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']'; $x8 = 'lit'; } } echo 'e9'; try { return id("5 a"+1); } finally { echo '[f10]';  } foreach([1,2] as $i){ try { try { $y15 = yield [id($o->np), $a['k']]; } catch(ErrorException $e){ echo '[c14:', substr($e->getMessage(),0,14), ']'; return $u; } } catch(ErrorException $e){ echo '[c13:', substr($e->getMessage(),0,14), ']'; try { $x18 = tt(2.5); $x19 = dep('lit'); } finally { echo '[f17]';  } } } yield 0; }
function c19(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = id(w()) . dep('lit') . $a['k']; return (string)$u; yield [$d, $d]; yield 0; }
function c20(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $y1 = yield $u ?? 3; foreach([1,2] as $i){ foreach([1,2] as $i){ foreach([1,2] as $i){ $x5 = 'lit'; } } } return tt(2.5); try { $x8 = tt(2.5); } finally { echo '[f7]';  } yield 0; }
function c21(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { return (string)$u; $x3 = id($u); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; try { $x5 = cat([$u ?? 3, $u ?? 3], (string)$u . w()); try { $x7 = cat(id('lit'), $$n . dep()) . tw() . cat(tw(), "5 a"+1); } finally { echo '[f6]';  } } finally { echo '[f4]';  } } return tt(2.5); yield 0; }
function c22(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = $$n; $y2 = yield cat([$u, $a['k']], 'lit'); yield 0; }
function c23(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { foreach([1,2] as $i){ yield $o->np . tt($d) . id($u); } } finally { echo '[f2]';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } echo 'e5'; if (dep(cat(tw(), w()))) { $y7 = yield id('lit') . $u . tt(2.5) . "5 a"+1; } try { $x9 = $u ?? 3; $x10 = tt(cat("5 a"+1, $u ?? 3)); } finally { echo '[f8]';  } yield 0; }
function c24(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield [$o->np . w(), tt(2.5) . $u] => $u; return dep(w()) . "5 a"+1; try { return tt(2.5); $x5 = dep($$n); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c25(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield $a['k']; yield $a['k'] => $u; try { $y4 = yield (string)$u; } finally { echo '[f3]';  } yield 0; }
function c26(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $y1 = yield ["5 a"+1, tt(2.5)]; yield $d; try { try { try { return tw() . 'lit'; echo 'e7'; } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']'; yield [$$n, ti(1.5)] => $d; } finally { echo '[f5]';  } try { yield $$n; $x11 = 'lit'; } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f9]';  } } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; return $$n; } finally { echo '[f4]';  } yield (string)$u => ti(1.5); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; try { foreach([1,2] as $i){ $x16 = tt($u); } } catch(ErrorException $e){ echo '[c14:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f3]';  } yield [tt(2.5), "5 a"+1]; yield 0; }
function c27(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; return $u ?? 3; yield 0; }
function c28(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield $$n; try { echo 'e3'; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } $x4 = cat(tt((string)$u), cat(w(), cat(ti(1.5), $u))); echo 'e5'; yield 0; }
function c29(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $x2 = $d; $x3 = [$$n, (string)$u]; } finally { echo '[f1]';  } try { try { try { yield cat(tt(tt((string)$u)), $$n); } finally { echo '[f6]';  } } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f5]';  } return $d; } finally { echo '[f4]';  } try { try { return "5 a"+1; } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f10]';  } return tt($$n); } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']'; echo 'e13'; } finally { echo '[f9]';  } yield 0; }
function c30(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { try { yield id(id(dep('lit'))); } finally { echo '[f3]';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } try { $x6 = [tw(), cat($u, $u ?? 3)]; try { $x8 = "5 a"+1; $x9 = (string)$u; } finally { echo '[f7]';  } } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f5]';  } } finally { echo '[f1]';  } try { try { $x12 = $o->np; } catch(ErrorException $e){ echo '[c11:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f11]';  } } finally { echo '[f10]';  } yield 0; }
function c31(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { return $u; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; return $u ?? 3; } } finally { echo '[f1]';  } return $d; try { try { try { $x9 = tt($a['k']); $x10 = id(id(id(w()))); } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f8]';  } yield $u ?? 3; } finally { echo '[f7]';  } if (w() . $o->np) { yield id([tt(2.5), $d]) . $$n; } } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f6]';  } yield 0; }
function c32(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { $x3 = cat($$n, tt(dep($d))); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; yield id(cat([(string)$u, 'lit'], $u ?? 3)); } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; $x5 = ti(1.5); } finally { echo '[f1]'; try { $x7 = [tw() . $u, dep()] . tt($a['k']) . "5 a"+1; return $a['k']; } finally { echo '[f6]';  } } $x9 = $u ?? 3; yield $u; try { $x12 = tt(2.5); } finally { echo '[f11]';  } yield 0; }
function c33(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return $d . dep(id('lit')); return dep(); yield 0; }
function c34(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return id(cat($d, dep(dep()))); try { try { yield tt(2.5); try { $y6 = yield dep('lit'); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } yield dep($u) => id(tw()) . $$n; $x8 = cat(ti(1.5) . cat($u ?? 3, ti(1.5)), tt(2.5)); yield 0; }
function c35(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return cat(ti(1.5), tt(2.5)); return id(id('lit') . dep("5 a"+1)); yield 0; }
function c36(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { try { $x4 = id(cat(ti(1.5), dep($u ?? 3))); echo 'e5'; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; return 'lit'; } try { $x8 = $o->np; } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f7]';  } yield 0; }
function c37(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return 'lit'; $y2 = yield id("5 a"+1); if (id("5 a"+1)) { if (cat((string)$u . "5 a"+1, $u)) { foreach([1,2] as $i){ yield [(string)$u . $$n . $a['k'], $u]; } } } try { $x8 = [ti(1.5), $u ?? 3]; } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } yield 0; }
function c38(){ $d=1; $a=[]; $o=new stdClass; $n='u'; yield $d => cat(dep($u), dep("5 a"+1)); yield 'lit' => (string)$u; echo 'e3'; try { try { try { $x7 = [id(ti(1.5)), [dep(), tw()]] . cat($u, $u); return tt($o->np) . (string)$u; } finally { echo '[f6]';  } return [tt(id(w())), cat($o->np, [$o->np, $u])]; } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } foreach([1,2] as $i){ try { $y12 = yield w(); return dep(id(w()) . tt($d)); } finally { echo '[f11]';  } } } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]';  } yield 0; }
function c39(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { yield "5 a"+1 => $a['k']; } finally { echo '[f1]'; $y3 = yield w(); } try { try { return id("5 a"+1); try { $x8 = tt(2.5); } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']'; return dep(dep()); } } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]';  } $y10 = yield tt(2.5) . w() . id(ti(1.5)) . tt(2.5); yield 0; }
function c40(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = id(id($u)); try { $x3 = ti(1.5); try { try { $x6 = [dep(tt(2.5)), "5 a"+1]; yield (string)$u; } finally { echo '[f5]';  } $x8 = tt(cat([tw(), tw()], [$u ?? 3, $$n])); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; $x9 = ti(1.5); } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; try { yield cat($u, tw()); try { return id($$n); yield $d; } catch(ErrorException $e){ echo '[c12:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f10]'; yield [(string)$u, id($$n)]; } } try { try { try { yield [w(), tt(cat((string)$u, w()))]; yield $a['k'] => [$$n, tw() . w()]; } catch(ErrorException $e){ echo '[c18:', substr($e->getMessage(),0,14), ']';  } $x21 = (string)$u; } finally { echo '[f17]';  } yield $d => tw() . "5 a"+1; } finally { echo '[f16]';  } yield 0; }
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
