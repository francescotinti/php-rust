<?php
class L { static $log=[]; static $mode='none'; static $n=0; }
function h($n,$s,$f,$l){ $bt=debug_backtrace(); $tag=$n.':'.substr($s,0,30).'@'.$l.'/'.($bt[1]['function']??'-'); L::$n++;
 switch(L::$mode){ case 'echo': echo "[$tag]"; return true; case 'false': L::$log[]=$tag; return false; case 'throw': throw new ErrorException($s,0,$n,$f,$l); }
 L::$log[]=$tag; return true; }
function t($l,$f){ L::$log=[]; L::$n=0; echo "#$l "; try{$r=json_encode($f());}catch(\Throwable $e){$r=get_class($e).': '.substr($e->getMessage(),0,40).' @'.$e->getLine().' '.($e->getTrace()[0]['function']??'-');} echo $r,' | ',implode(';',L::$log),"\n"; }
function tg($l,$f){ t($l, function() use($f){ $g=$f(); $out=[]; try { foreach($g as $k=>$v){ $out[]=[$k,$v]; } $out[]=['R',$g->getReturn()]; } catch(\Throwable $e){ $out[]=['X',get_class($e),substr($e->getMessage(),0,30),$e->getLine(),$e->getTrace()[0]['function']??'-']; } return $out; }); }
function w(){ return "5 apples"+1; }
function id($x){ return $x; }

function ti(int $x){ return $x; }
function tt(int $x){ try { return $x; } catch(Exception $e){ return 0; } }
#[\Deprecated("old")] function dep($x=1){ return $x; }
function cat($a,$b){ return json_encode([$a,$b]); }
function tw(){ try { return "7 z"+1; } catch(LogicException $e){ return 0; } }
function c1(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; try { return $a['k']; try { try { $x6 = 'lit'; } finally { echo '[f5]'; echo json_encode(id(id($u)) . $a['k']); } } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f2]';  } return id(id($u . tw())); if (ti(1.5)) { try { try { echo json_encode(id(tt("5 a"+1) . $$n)); } finally { echo '[f11]'; return id([$d, dep()]) . dep(); } return dep(); } finally { echo '[f10]';  } }  }
function c2(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode($d); try { echo 'e3'; } finally { echo '[f2]';  }  }
function c3(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { if (dep((string)$u)) { $x4 = dep(cat(dep($d), (string)$u)); } } finally { echo '[f2]';  } echo json_encode($u ?? 3); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; return dep($u) . cat("5 a"+1, ti(1.5)) . "5 a"+1; } finally { echo '[f1]'; $x7 = cat([$u, ['lit', $u]], [tw(), $u]); } try { echo json_encode("5 a"+1); } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']'; try { echo 'e11'; } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']';  } } if (tt(cat(tt(2.5), $d))) { try { try { $x15 = id(dep($u ?? 3)); echo 'e16'; } catch(ErrorException $e){ echo '[c14:', substr($e->getMessage(),0,14), ']';  } $x17 = cat(tt($u ?? 3), cat([tw(), dep()], "5 a"+1)); } catch(ErrorException $e){ echo '[c13:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f13]';  } }  }
function c4(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return w(); echo json_encode(tt(2.5));  }
function c5(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return tw(); try { echo json_encode(dep(id(tt(2.5)) . cat(w(), (string)$u))); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]'; echo json_encode(ti(1.5)); }  }
function c6(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode(tt('lit')); if ([ti(1.5), $u]) { try { try { echo json_encode((string)$u); $x6 = w(); } finally { echo '[f4]';  } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } } return tt($u);  }
function c7(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = tt((string)$u); if (dep()) { try { echo 'e4'; echo json_encode("5 a"+1); } finally { echo '[f3]';  } } echo json_encode(cat(tt($o->np), $$n . cat($a['k'], tw()))); try { try { echo 'e9'; try { $x11 = tt(2.5); $x12 = id(id(tt(2.5)) . id(dep())); } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f8]';  } } finally { echo '[f7]';  }  }
function c8(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode([tt(2.5) . id('lit'), 'lit' . (string)$u]); $x2 = $u; echo json_encode($o->np); return tt(dep($u ?? 3) . $u ?? 3 . w());  }
function c9(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { if (ti(1.5)) { $x3 = [$u, id(dep())]; } echo 'e4'; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } try { echo json_encode(id(cat(dep(), tt(2.5)))); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']'; try { try { return id(dep()) . ti(1.5) . $a['k']; $x10 = $u; } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']';  } echo json_encode(tt(w()) . [(string)$u, id($d)]); } finally { echo '[f7]';  } } foreach([1,2] as $i){ return [$u, $$n] . (string)$u; } echo 'e14';  }
function c10(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode(tt(2.5)); echo 'e2';  }
function c11(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo json_encode(ti(1.5) . cat(tt($u ?? 3), cat($u ?? 3, dep()))); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } echo json_encode('lit'); return id('lit');  }
function c12(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = tt($u); $x2 = $a['k']; echo json_encode(id(id(cat("5 a"+1, tt(2.5)))));  }
function c13(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = "5 a"+1; return [[$u ?? 3, "5 a"+1], tt(2.5)]; try { return $a['k']; if ($o->np) { try { return (string)$u; } finally { echo '[f6]';  } } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  }  }
function c14(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $x2 = dep(); return "5 a"+1; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } try { try { echo json_encode(dep()); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f5]';  } try { echo json_encode($$n . (string)$u); } finally { echo '[f7]';  } } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  }  }
function c15(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $x2 = tt(2.5); $x3 = cat(cat($$n . w(), $d . 'lit'), (string)$u); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } try { foreach([1,2] as $i){ if (dep(dep() . $a['k'])) { echo json_encode($u ?? 3); } } try { echo 'e9'; } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']'; $x10 = id(id($u)); } } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  }  }
function c16(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $x2 = ti(1.5); } finally { echo '[f1]';  } echo 'e3'; return [$d, ti(1.5)];  }
function c17(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo json_encode(cat(id($o->np), cat(w(), $o->np)) . dep("5 a"+1 . $o->np)); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } echo 'e3';  }
function c18(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = $u; try { return $u . dep($d) . dep((string)$u); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } $x4 = $a['k'];  }
function c19(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return cat(id(ti(1.5) . tt(2.5)), dep()); $x2 = $a['k']; $x3 = tt(2.5);  }
function c20(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { return [dep(dep() . dep()), dep(ti(1.5))]; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } $x4 = dep(); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } try { return ti(1.5); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']'; try { $x8 = tt('lit'); } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f7]'; $x9 = id(id((string)$u) . $a['k']); } }  }
function c21(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if (dep($u ?? 3 . 'lit')) { try { return dep(); echo json_encode($$n); } finally { echo '[f2]';  } } return $d; echo json_encode(ti(1.5)); return $u;  }
function c22(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; $x2 = $u; echo json_encode((string)$u); $x4 = $o->np . tt($u) . $u ?? 3;  }
function c23(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode(tt(ti(1.5) . 'lit')); if (dep(cat($a['k'], $o->np))) { $x3 = $u; } try { return w(); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; foreach([1,2] as $i){ $x7 = cat(dep($o->np), $u) . cat('lit', cat($o->np, tt(2.5))); } } finally { echo '[f4]';  }  }
function c24(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { return [w() . $a['k'] . tt((string)$u), id(id($u ?? 3))]; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } echo json_encode($o->np);  }
function c25(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo json_encode($d); echo 'e3'; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } echo 'e4'; try { try { echo json_encode(dep(id(tt(2.5)))); return $$n; } finally { echo '[f6]';  } try { try { return $u ?? 3; } finally { echo '[f10]';  } try { $x13 = tt(2.5); echo json_encode($u); } catch(ErrorException $e){ echo '[c12:', substr($e->getMessage(),0,14), ']'; $x15 = 'lit'; } } finally { echo '[f9]';  } } finally { echo '[f5]';  }  }
function c26(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return $u; try { try { try { $x5 = 'lit'; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } return tw(); } finally { echo '[f2]';  }  }
function c27(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { try { $x4 = dep(dep() . [$a['k'], $a['k']]); $x5 = tt($u); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } return id(w() . $u); } finally { echo '[f2]';  } try { echo 'e8'; } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f1]';  } return [id(w()), $a['k']];  }
function c28(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode([ti(1.5), 'lit']); if (tw()) { try { $x4 = "5 a"+1; } finally { echo '[f3]';  } } try { try { try { echo json_encode((string)$u); } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']'; echo json_encode([tt(ti(1.5)), cat(tt(ti(1.5)), w())]); } echo json_encode(tt($$n)); } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } return [$u, $a['k']]; } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f5]';  }  }
function c29(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return $u; try { echo json_encode(tt(tt($u . $a['k']))); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } echo json_encode((string)$u); foreach([1,2] as $i){ if (id(w())) { try { $x8 = $o->np . "5 a"+1; $x9 = $u; } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']'; return [(string)$u, tt(2.5)]; } finally { echo '[f7]';  } } }  }
function c30(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; echo json_encode('lit'); try { echo json_encode($a['k']); try { echo json_encode(dep()); } finally { echo '[f5]'; return $$n; } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } $x8 = tt(2.5);  }
function c31(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode(cat([[ti(1.5), $u ?? 3], $u], cat(ti(1.5), $u))); try { $x3 = [tt($$n . $a['k']), (string)$u]; echo json_encode(id(cat(dep($u ?? 3), $u))); } finally { echo '[f2]';  } try { $x6 = $u ?? 3; } finally { echo '[f5]';  } echo 'e7';  }
function c32(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = tw(); echo json_encode(w()); try { return id(tt([$$n, 'lit'])); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } return [dep(id(tw())), $u];  }
function c33(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo json_encode(id($$n)); try { return [[[ti(1.5), "5 a"+1], (string)$u], $o->np]; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } try { echo json_encode('lit'); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  }  }
function c34(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return $u; echo json_encode($u); foreach([1,2] as $i){ try { $x5 = [[id($u ?? 3), $u], dep()]; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]'; if (tt('lit' . $u ?? 3)) { $x7 = id("5 a"+1); } } } try { try { try { return $u . cat("5 a"+1, "5 a"+1); return [dep($u), [['lit', $u], id((string)$u)]]; } finally { echo '[f10]';  } return ['lit', 'lit']; } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f8]';  }  }
function c35(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode($u); echo json_encode(dep($o->np)); $x3 = $o->np;  }
function c36(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if (dep(id($o->np))) { echo json_encode(cat(dep(), $u ?? 3)); } foreach([1,2] as $i){ $x4 = $u ?? 3 . ti(1.5); } try { try { $x7 = cat([id($d), id($u)], id(w())); } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } try { return id((string)$u . (string)$u); } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']'; echo json_encode($a['k']); } finally { echo '[f8]';  }  }
function c37(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo json_encode([tt($u), tw()] . (string)$u); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; return ti(1.5); } echo 'e4'; return $o->np; return $$n;  }
function c38(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode(tt([w(), w()])); try { return $u ?? 3; try { return tt(w()); echo json_encode('lit'); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; echo json_encode((string)$u . "5 a"+1 . 'lit'); } echo 'e8';  }
function c39(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { if ('lit' . (string)$u . tt(2.5)) { try { echo json_encode(id(['lit', tt($d)])); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]'; echo json_encode([tt(2.5), "5 a"+1 . [tw(), ti(1.5)]]); } } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; return id(dep()); } return id([cat($a['k'], tw()), 'lit']); echo json_encode(id(w())); try { try { echo json_encode(cat((string)$u, id($a['k']))); echo 'e12'; } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f10]';  } } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']';  }  }
function c40(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = [tt(w()), $u]; foreach([1,2] as $i){ return tt(cat(tw(), tt($d))); } echo json_encode([id($a['k']), cat($u, dep($$n))]);  }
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
