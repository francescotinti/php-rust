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
function c1(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo json_encode(tt(2.5) . [cat(tt(2.5), $d), 'lit']); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } return id(tw()); $x4 = id(cat(tt((string)$u), dep($o->np))); echo json_encode(id(id([$u, $o->np])));  }
function c2(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return $$n; echo 'e2'; echo 'e3'; echo json_encode($o->np);  }
function c3(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = tw(); try { echo 'e3'; foreach([1,2] as $i){ return cat('lit', id($a['k'])) . tt($a['k']); } } finally { echo '[f2]';  } try { $x7 = dep($u); try { try { $x10 = $d; echo json_encode(id(id([(string)$u, $$n]))); } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']';  } echo 'e12'; } finally { echo '[f8]'; try { return $a['k']; } catch(ErrorException $e){ echo '[c13:', substr($e->getMessage(),0,14), ']';  } } } finally { echo '[f6]';  } $x15 = [(string)$u, $u];  }
function c4(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; return tw(); if ($o->np) { try { try { $x6 = $u ?? 3; $x7 = [cat(tt(tw()), dep((string)$u)), cat($u, dep()) . $d . "5 a"+1]; } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } $x8 = "5 a"+1; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]'; try { $x10 = tt(dep(tt(tw()))); } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']'; $x11 = id($u); } } }  }
function c5(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo json_encode(tt(tt(id((string)$u)))); echo 'e3'; } finally { echo '[f1]';  } if (w()) { try { $x6 = id(id(id($o->np))); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f5]'; echo json_encode($d); } } return cat(ti(1.5), $o->np) . ti(1.5); try { if (cat(dep($o->np), w())) { try { $x12 = id($d); } catch(ErrorException $e){ echo '[c11:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f11]';  } } $x13 = $u ?? 3; } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']'; $x14 = tt(2.5); } finally { echo '[f9]';  }  }
function c6(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = tt('lit'); echo json_encode((string)$u);  }
function c7(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { try { $x4 = $$n; $x5 = w(); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } try { echo json_encode(w()); try { $x9 = $u ?? 3; return w(); } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f6]';  } } finally { echo '[f1]';  } try { $x12 = $u; echo 'e13'; } catch(ErrorException $e){ echo '[c11:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f11]';  } try { $x15 = $a['k']; } catch(ErrorException $e){ echo '[c14:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f14]';  }  }
function c8(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $x2 = $$n; try { $x4 = tt(cat(w(), tw())) . dep($d) . id(dep()); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f1]';  } return id($$n); echo json_encode(dep($a['k'])); $x7 = ti(1.5);  }
function c9(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = $a['k']; $x2 = $d; try { foreach([1,2] as $i){ try { return id(ti(1.5) . $$n . $o->np); $x7 = $u . dep(tt(ti(1.5))); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']'; return tw(); } } try { echo 'e10'; try { $x12 = (string)$u; return tt([[$u, $a['k']], $a['k']]); } catch(ErrorException $e){ echo '[c11:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f9]';  } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  }  }
function c10(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = $o->np; try { $x3 = $$n; echo 'e4'; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  }  }
function c11(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ return $u; } $x3 = $u ?? 3;  }
function c12(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo json_encode($d); echo json_encode($d); } finally { echo '[f1]';  } return $o->np; try { return $a['k']; } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  }  }
function c13(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode(id($d)); foreach([1,2] as $i){ try { return tt(2.5); echo json_encode((string)$u); } finally { echo '[f3]';  } } foreach([1,2] as $i){ echo 'e7'; }  }
function c14(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $x2 = [ti(1.5), id(w()) . id(w())]; try { $x4 = $o->np; foreach([1,2] as $i){ $x6 = (string)$u; } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; $x7 = id("5 a"+1); } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } echo json_encode(tw());  }
function c15(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return tt($$n); if ((string)$u) { echo json_encode($u); }  }
function c16(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; echo json_encode(dep());  }
function c17(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return dep([w(), tt("5 a"+1)]); try { try { return 'lit'; try { $x6 = w(); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']'; $x7 = cat($d, $u); } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } foreach([1,2] as $i){ echo json_encode($u ?? 3); } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } return dep(tt("5 a"+1) . tt($u)); try { if (dep($a['k'])) { if ($$n) { $x14 = tw(); } } } finally { echo '[f11]';  }  }
function c18(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { return $a['k']; echo 'e3'; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } try { try { try { echo json_encode($$n); } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } try { $x9 = (string)$u; } finally { echo '[f8]';  } } finally { echo '[f5]';  } } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } try { foreach([1,2] as $i){ return $$n; } } finally { echo '[f10]';  } try { echo json_encode(id(dep())); foreach([1,2] as $i){ return $u; } } finally { echo '[f13]';  }  }
function c19(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = dep($u ?? 3); try { foreach([1,2] as $i){ $x4 = id(id($a['k'])); } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } $x5 = $d;  }
function c20(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode($u); return $a['k'];  }
function c21(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return tt([ti(1.5), ti(1.5) . $$n]); echo json_encode(cat(id(ti(1.5)), id($u ?? 3))); echo json_encode($u ?? 3); foreach([1,2] as $i){ try { return tt(2.5); foreach([1,2] as $i){ echo json_encode(cat($a['k'], $u ?? 3)); } } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f5]';  } }  }
function c22(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if (dep()) { return tw(); } $x3 = [id($d), $d]; try { return 'lit'; echo 'e6'; } finally { echo '[f4]';  }  }
function c23(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; echo json_encode([tt([tt(2.5), w()]), $$n]); return $a['k'];  }
function c24(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { echo 'e3'; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]'; return tw(); } try { echo json_encode(id([tw(), dep()])); $x7 = id(dep(id($$n))); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f5]';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } echo json_encode(dep(cat(tt(2.5), $d))); try { echo json_encode((string)$u); } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']'; try { echo 'e12'; if (tt(tw()) . $o->np) { $x14 = [ti(1.5) . tw() . tw(), tw()]; } } catch(ErrorException $e){ echo '[c11:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f11]'; return $u ?? 3; } } finally { echo '[f9]';  }  }
function c25(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return tt(2.5); if (id($a['k'])) { return tt(2.5); } $x4 = $u;  }
function c26(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { echo 'e3'; try { $x5 = "5 a"+1; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f2]';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } echo json_encode([[$u ?? 3, $u ?? 3], id($a['k']) . $d]); try { try { echo 'e9'; } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f8]';  } try { return $u ?? 3; } finally { echo '[f10]';  } } finally { echo '[f7]';  } return dep([tt(dep()), ti(1.5)]);  }
function c27(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; try { try { $x4 = cat(['lit', $$n], cat(cat($u ?? 3, (string)$u), $u ?? 3)); } finally { echo '[f3]';  } } finally { echo '[f2]';  } echo json_encode(dep($u));  }
function c28(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; try { try { return $o->np; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } try { echo json_encode(tt('lit') . dep(cat($u, $u))); echo 'e7'; } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } try { $x9 = cat($a['k'], [$d, [tt(2.5), $u]]); try { $x11 = w(); } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f10]';  } } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']';  }  }
function c29(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if ([dep($$n), id(tw())]) { try { try { $x4 = $u ?? 3; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; $x5 = $$n; } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } } return id($$n); return [[(string)$u, ti(1.5)], (string)$u];  }
function c30(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $x2 = $d; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } if (tt($u)) { try { return tt("5 a"+1); try { echo json_encode(w()); } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]';  } } try { return id($d); } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']';  }  }
function c31(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = cat([tw(), cat(ti(1.5), tw())], "5 a"+1); try { try { foreach([1,2] as $i){ echo 'e5'; } $x6 = 'lit'; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } $x7 = id(id('lit')); } finally { echo '[f2]';  }  }
function c32(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { echo 'e3'; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; try { $x5 = $u ?? 3; return $$n; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]';  } } $x7 = $d . id(tw()) . $a['k']; echo json_encode(ti(1.5)); echo json_encode(id($u));  }
function c33(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return $u ?? 3; $x2 = $d; $x3 = "5 a"+1; try { $x5 = $o->np; if ((string)$u) { echo 'e7'; } } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  }  }
function c34(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode(tt($$n)); echo json_encode('lit'); return ti(1.5);  }
function c35(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { try { $x4 = id($o->np); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; $x5 = cat(cat($u, tt($u ?? 3)), $$n); } finally { echo '[f2]';  } } finally { echo '[f1]';  } echo 'e6';  }
function c36(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { $x3 = tt(id(cat($u ?? 3, $u))); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } try { return id('lit'); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; echo 'e6'; } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; $x7 = $a['k']; } $x8 = $o->np; echo 'e9';  }
function c37(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { if ((string)$u . 'lit' . tw()) { echo 'e3'; } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } return $o->np . $o->np; return [tt((string)$u), (string)$u];  }
function c38(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return 'lit'; try { echo json_encode('lit'); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; echo json_encode(tt(2.5) . $d); } finally { echo '[f2]';  }  }
function c39(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode("5 a"+1); try { foreach([1,2] as $i){ try { echo json_encode((string)$u); echo json_encode(tt(2.5)); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; echo json_encode($$n); } } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  }  }
function c40(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; if ([tw(), w()]) { $x3 = $$n; }  }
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
