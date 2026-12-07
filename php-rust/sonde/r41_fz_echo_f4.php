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
function c1(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { if ('lit' . id('lit')) { echo json_encode(id($u . w() . (string)$u . $o->np)); } echo json_encode($$n); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } echo json_encode(["5 a"+1 . $o->np, [(string)$u, dep()]] . $u); foreach([1,2] as $i){ echo json_encode($o->np); }  }
function c2(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $x2 = dep([$u ?? 3, id('lit')]); } finally { echo '[f1]';  } try { echo json_encode(dep($u ?? 3)); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  }  }
function c3(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo json_encode($a['k']); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } return id('lit');  }
function c4(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo json_encode(dep(id(dep()) . dep())); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } return $d;  }
function c5(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode([$u ?? 3, $$n]); try { return 'lit'; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } $x4 = id("5 a"+1 . tt($o->np));  }
function c6(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if ($u . $u) { echo json_encode($o->np); } echo json_encode(dep(ti(1.5) . tw())); if (cat(cat($u, tw()), $u ?? 3 . (string)$u)) { echo 'e5'; }  }
function c7(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = $u; return tt(w());  }
function c8(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { $x3 = $u; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; echo 'e4'; } } finally { echo '[f1]';  } foreach([1,2] as $i){ return $u ?? 3; } $x7 = $o->np;  }
function c9(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { return $u; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; echo json_encode($$n); } try { return tt(2.5) . dep() . $o->np . dep(); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f5]'; if (tt(2.5)) { return w(); } } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; return 'lit'; } echo 'e10'; try { return [$o->np, cat($a['k'], 'lit')]; echo json_encode([cat(tt(2.5), dep()), id($d)] . 'lit'); } catch(ErrorException $e){ echo '[c11:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f11]';  } $x14 = $u;  }
function c10(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { $x3 = w(); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } $x4 = cat('lit', $o->np);  }
function c11(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { return tt(ti(1.5)); foreach([1,2] as $i){ echo 'e4'; } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } echo 'e5'; echo json_encode(ti(1.5));  }
function c12(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = dep() . id("5 a"+1); try { echo json_encode(tt(2.5)); } finally { echo '[f2]';  }  }
function c13(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return [cat(id(tt(2.5)), [$a['k'], 'lit']), tt("5 a"+1)]; echo 'e2'; if (tt((string)$u . w())) { echo json_encode(dep()); } try { $x6 = dep(); } finally { echo '[f5]';  }  }
function c14(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = cat(tt(2.5), $d); return id("5 a"+1); try { echo json_encode(tt("5 a"+1)); } finally { echo '[f3]';  }  }
function c15(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = ti(1.5); try { try { try { $x5 = "5 a"+1; echo json_encode($a['k']); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } try { $x8 = id("5 a"+1); } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } return id(id(tw() . $d));  }
function c16(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { return dep((string)$u); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } echo 'e3';  }
function c17(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return $d . id(tt(2.5)) . $$n; return $d; echo json_encode(id(id(tt($o->np)))); try { try { echo json_encode([ti(1.5), cat(id((string)$u), $$n)]); return (string)$u; } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f5]';  } try { echo json_encode(id('lit')); } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']'; try { echo json_encode(tt(tt(2.5))); $x12 = tw(); } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f8]'; try { return cat(w(), id($u)) . id(cat(w(), "5 a"+1)); } catch(ErrorException $e){ echo '[c13:', substr($e->getMessage(),0,14), ']';  } } } finally { echo '[f4]';  }  }
function c18(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { echo json_encode($a['k']); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; try { echo 'e5'; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]'; $x6 = [tw(), id(cat($u, $u))]; } } echo 'e7'; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } return (string)$u; $x9 = $$n; echo json_encode($d);  }
function c19(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; try { foreach([1,2] as $i){ try { $x5 = dep(ti(1.5) . ti(1.5)); echo json_encode($u ?? 3); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; $x7 = tw(); } } try { $x9 = $u ?? 3; $x10 = $a['k']; } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; echo json_encode($o->np); } try { try { return id(tt(tt(tt(2.5)))); echo json_encode(tt($d . $u)); } finally { echo '[f13]';  } try { echo json_encode($u); } catch(ErrorException $e){ echo '[c16:', substr($e->getMessage(),0,14), ']'; return tt(2.5); } } catch(ErrorException $e){ echo '[c12:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f12]';  } try { return $$n; } finally { echo '[f19]';  }  }
function c20(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return 'lit'; echo json_encode($o->np);  }
function c21(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return (string)$u; try { try { $x4 = (string)$u; echo 'e5'; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; echo json_encode(id(dep($u ?? 3) . "5 a"+1)); } finally { echo '[f3]';  } try { try { return ["5 a"+1, $o->np]; $x10 = tt(2.5); } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; foreach([1,2] as $i){ return tt(2.5); } } echo json_encode(cat($u, w()));  }
function c22(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode("5 a"+1); echo json_encode($d); echo json_encode(id($u) . dep());  }
function c23(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = $$n; try { echo json_encode(tt(2.5)); foreach([1,2] as $i){ return cat([$a['k'], tw()] . $$n, $$n); } } finally { echo '[f2]';  } if (id(w() . $$n)) { try { try { $x9 = $o->np; echo json_encode((string)$u); } finally { echo '[f8]';  } } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f7]';  } }  }
function c24(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { echo json_encode(ti(1.5)); echo 'e4'; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } echo json_encode(dep());  }
function c25(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode([ti(1.5), tt(2.5)]); foreach([1,2] as $i){ return id(tt($o->np)); } try { $x5 = "5 a"+1; return dep(); } finally { echo '[f4]';  }  }
function c26(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { foreach([1,2] as $i){ return tt($o->np); } } finally { echo '[f1]';  } $x4 = $o->np;  }
function c27(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return id($u); return dep(); return $u . 'lit'; try { try { echo 'e6'; } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } echo 'e7'; } finally { echo '[f4]';  }  }
function c28(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { foreach([1,2] as $i){ echo json_encode($$n); } foreach([1,2] as $i){ $x6 = id('lit'); } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } $x7 = tt(2.5);  }
function c29(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo json_encode(id([$u, w()])); } finally { echo '[f1]'; return $u ?? 3; } return $o->np; return 'lit';  }
function c30(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return $d; try { try { try { $x5 = $u ?? 3; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } try { return id(tt(dep(tw()))); } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } if ($o->np) { if (dep($o->np)) { echo 'e10'; } }  }
function c31(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ $x2 = $u . ti(1.5); } echo json_encode(dep(tt(cat($o->np, tw())))); echo json_encode((string)$u); try { try { $x7 = tt([dep(), $$n]) . cat(tw(), $a['k']); } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } return $o->np; } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  }  }
function c32(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = tt((string)$u); try { echo 'e3'; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } try { echo json_encode(tt(id(ti(1.5)))); echo 'e6'; } finally { echo '[f4]'; try { echo json_encode($u); try { echo json_encode($u ?? 3 . cat(cat(tt(2.5), "5 a"+1), "5 a"+1)); } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']'; $x11 = tt(id($d)); } } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f7]';  } } echo 'e12';  }
function c33(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode(cat([$$n, $$n] . cat($$n, 'lit'), $o->np)); try { echo json_encode($o->np); } finally { echo '[f2]';  }  }
function c34(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ echo json_encode($d); } $x3 = [$u ?? 3, [[$a['k'], tw()], dep($d)]];  }
function c35(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = tt(2.5) . $u ?? 3 . $$n; $x2 = $d; echo 'e3'; try { return $u; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]';  }  }
function c36(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { if ('lit') { try { $x4 = [$u, dep()]; echo 'e5'; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; echo json_encode($d); } } } finally { echo '[f1]';  } return $$n; try { try { if ([dep($$n), tw()]) { echo json_encode(dep()); } } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']'; foreach([1,2] as $i){ $x13 = $d; } } finally { echo '[f9]';  } } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f8]';  } echo json_encode(cat("5 a"+1, $a['k']) . [dep(ti(1.5)), id($u ?? 3)]);  }
function c37(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return [[$d, $a['k']], id((string)$u)] . id(tt(2.5)) . ti(1.5); echo json_encode(id(dep($$n))); try { try { try { echo json_encode(tt(cat($$n, "5 a"+1))); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']'; return tw(); } finally { echo '[f5]';  } echo json_encode(id(cat(ti(1.5), id('lit')))); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } foreach([1,2] as $i){ try { echo json_encode(dep()); return [tt(2.5), id($d)] . tw(); } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']';  } } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; echo json_encode([id(id((string)$u)), [$a['k'] . tt(2.5), 'lit']]); } finally { echo '[f3]';  } return id(ti(1.5));  }
function c38(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $x2 = tt(2.5); return tt($u ?? 3) . id(ti(1.5)); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } try { echo 'e5'; return id($d); } finally { echo '[f4]';  } echo json_encode('lit');  }
function c39(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode($u); foreach([1,2] as $i){ echo 'e3'; }  }
function c40(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = tt("5 a"+1); return cat(cat((string)$u, cat(ti(1.5), tw())), dep([dep(), dep()]));  }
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
