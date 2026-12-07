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
function c1(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return tt(2.5); $x2 = cat($u, $u ?? 3) . $a['k'] . $o->np; return $a['k'];  }
function c2(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode(id(cat(w(), ti(1.5))) . $u); $x2 = tt([$d . $o->np, dep("5 a"+1)]);  }
function c3(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo json_encode($d); try { try { $x5 = dep(); echo json_encode($d); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]';  } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; $x7 = dep(); } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; foreach([1,2] as $i){ try { echo json_encode($u ?? 3); $x11 = $u; } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']';  } } } try { echo 'e13'; echo json_encode(tt($u)); } finally { echo '[f12]'; return cat($u, $$n); }  }
function c4(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode([dep($$n) . $u ?? 3, $a['k']]); foreach([1,2] as $i){ try { $x4 = (string)$u; } finally { echo '[f3]';  } } echo json_encode($d . $o->np);  }
function c5(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode($o->np); try { $x3 = tt((string)$u); try { $x5 = tw(); } finally { echo '[f4]';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } echo 'e6';  }
function c6(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return cat($a['k'], dep()); foreach([1,2] as $i){ return $o->np . id(tt((string)$u)); } echo 'e4'; echo 'e5';  }
function c7(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; echo json_encode(id($u ?? 3)); try { echo json_encode(dep($a['k'])); $x5 = [cat(cat('lit', "5 a"+1), dep("5 a"+1)), dep()]; } finally { echo '[f3]'; echo json_encode($u); }  }
function c8(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ try { try { return id(id($u) . $o->np); echo json_encode($u); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; echo json_encode(dep($a['k'])); } try { $x8 = [[dep(), tt(tt(2.5))], tt(2.5)]; echo json_encode(tw()); } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f7]'; return $d; } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } } try { echo 'e12'; $x13 = w(); } finally { echo '[f11]';  } try { $x15 = id($a['k']); } catch(ErrorException $e){ echo '[c14:', substr($e->getMessage(),0,14), ']'; echo json_encode(cat(id((string)$u), dep($u ?? 3))); } finally { echo '[f14]';  }  }
function c9(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; try { $x3 = tt("5 a"+1); } finally { echo '[f2]';  }  }
function c10(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode([$u, dep()]); echo json_encode(tt(cat($u, id(dep())))); try { try { try { $x6 = id([$$n, cat(tw(), ti(1.5))]); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } try { echo json_encode([[$$n, cat(ti(1.5), (string)$u)], $u]); echo 'e9'; } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f7]';  } } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; echo json_encode(tw()); } } finally { echo '[f3]';  }  }
function c11(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { return $a['k']; try { echo json_encode(cat([$u, cat($a['k'], (string)$u)], 'lit')); } finally { echo '[f4]';  } } finally { echo '[f2]'; try { echo 'e7'; } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']'; $x8 = dep(); } finally { echo '[f6]'; echo json_encode(cat(dep(), tt(2.5))); } } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } return tt(dep() . id($u ?? 3)); try { if (ti(1.5) . $u . w()) { try { $x14 = [dep(), cat($d, id($u ?? 3))]; return w(); } catch(ErrorException $e){ echo '[c13:', substr($e->getMessage(),0,14), ']';  } } $x16 = $u ?? 3; } catch(ErrorException $e){ echo '[c11:', substr($e->getMessage(),0,14), ']';  } return tt('lit') . tw();  }
function c12(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; return $u . dep(w()); return $a['k']; try { echo json_encode("5 a"+1); foreach([1,2] as $i){ echo json_encode(tt($u)); } } finally { echo '[f4]';  }  }
function c13(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { try { $x4 = $u ?? 3; $x5 = $$n; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } try { try { echo json_encode(tw()); return cat($u . [$u, w()], tt(id(w()))); } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f7]'; $x10 = cat(tt("5 a"+1 . "5 a"+1), w()); } } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']'; if (["5 a"+1, $d]) { $x12 = $$n; } } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; echo json_encode($$n); } echo json_encode($u ?? 3);  }
function c14(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ echo json_encode(cat(tt(ti(1.5)), id(tt($d)))); } echo json_encode($a['k']); try { $x5 = $d; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; try { echo json_encode(tt(dep(dep()))); return dep(id(dep(w()))); } finally { echo '[f6]';  } }  }
function c15(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode(cat((string)$u . $o->np, $d)); if (dep(tt($$n))) { return [[tw() . $a['k'], dep()], (string)$u . dep()]; }  }
function c16(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ try { try { echo json_encode(id([$u, $u])); } finally { echo '[f3]';  } } finally { echo '[f2]';  } } return id("5 a"+1); $x6 = dep($o->np);  }
function c17(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ return tt(2.5); } try { try { try { echo json_encode($o->np); return "5 a"+1; } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']'; $x8 = dep(tw()); } } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; $x9 = [$u ?? 3, dep(["5 a"+1, "5 a"+1])]; } finally { echo '[f4]';  } foreach([1,2] as $i){ echo json_encode(id([tt($$n), $a['k']])); } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; $x12 = $d; } $x13 = tt($u);  }
function c18(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = tw() . (string)$u; return tt($d); try { $x4 = [ti(1.5), $a['k']]; echo json_encode(cat(dep(w()) . dep(), (string)$u)); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } echo json_encode($u);  }
function c19(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = ['lit', id(dep(ti(1.5)))]; try { return dep(); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } echo 'e4';  }
function c20(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode("5 a"+1); try { return cat(tt($u), $$n); } finally { echo '[f2]';  }  }
function c21(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { return [$d, id(id(w()))]; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; echo json_encode($u); } foreach([1,2] as $i){ return tt(ti(1.5)); } foreach([1,2] as $i){ echo json_encode("5 a"+1); } echo json_encode(dep());  }
function c22(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return id("5 a"+1) . cat(cat($o->np, $o->np), w()); $x2 = dep(); try { echo 'e4'; return dep(); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } try { try { echo 'e8'; foreach([1,2] as $i){ echo 'e10'; } } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } return $a['k']; } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  }  }
function c23(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; echo 'e2'; echo json_encode('lit'); echo json_encode($u ?? 3);  }
function c24(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if (dep()) { echo 'e2'; } echo 'e3'; try { if (tt($$n)) { echo json_encode(tw()); } } finally { echo '[f4]';  }  }
function c25(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return $u; if ($u ?? 3) { echo json_encode(dep((string)$u)); } echo json_encode(id(id("5 a"+1) . [tw(), $d])); $x5 = cat($o->np, tt("5 a"+1));  }
function c26(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; echo 'e2'; echo json_encode(w());  }
function c27(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { foreach([1,2] as $i){ try { $x4 = $d; echo json_encode(w()); } finally { echo '[f3]';  } } try { echo 'e7'; } finally { echo '[f6]';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } echo 'e8'; $x9 = (string)$u; echo json_encode(w());  }
function c28(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = w(); try { try { echo json_encode([tt(2.5), $a['k']]); foreach([1,2] as $i){ $x6 = tt($d); } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f2]';  } return id(tt('lit'));  }
function c29(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = dep(tt((string)$u)); return $o->np;  }
function c30(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return $o->np; if (dep()) { try { foreach([1,2] as $i){ echo 'e5'; } try { echo 'e7'; echo json_encode($u); } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } }  }
function c31(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return dep($o->np); echo json_encode(dep()); return (string)$u; try { echo json_encode("5 a"+1); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; $x6 = $u; } finally { echo '[f4]';  }  }
function c32(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if (cat(cat("5 a"+1, $u), cat(tt(2.5), $o->np))) { try { foreach([1,2] as $i){ return tt($u); } $x5 = [tt(dep($$n)), id($a['k'])]; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; echo 'e6'; } finally { echo '[f2]';  } } try { $x8 = tw(); echo 'e9'; } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']'; try { foreach([1,2] as $i){ $x12 = $$n; } try { $x14 = $a['k']; } catch(ErrorException $e){ echo '[c13:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f10]';  } }  }
function c33(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; return id("5 a"+1); $x3 = ti(1.5);  }
function c34(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if ("5 a"+1) { return [dep($d), id(tt(2.5)) . id(tw())]; } return [id(dep()) . $d, (string)$u];  }
function c35(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if (tt(cat("5 a"+1, $o->np))) { return dep((string)$u . 'lit' . tt(2.5)); } $x3 = $u ?? 3 . 'lit'; echo json_encode(["5 a"+1, tw()] . cat($a['k'], dep(dep()))); echo json_encode(cat($u ?? 3, $u ?? 3));  }
function c36(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo json_encode("5 a"+1); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; try { if (tt(tt(tw()))) { $x5 = "5 a"+1; } foreach([1,2] as $i){ echo 'e7'; } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; echo 'e8'; } finally { echo '[f3]';  } } try { try { $x11 = id(dep() . $d); } finally { echo '[f10]';  } $x12 = id([[dep(), 'lit'], ti(1.5)]); } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']'; try { try { $x15 = tt($d); echo 'e16'; } catch(ErrorException $e){ echo '[c14:', substr($e->getMessage(),0,14), ']'; $x17 = $u ?? 3; } finally { echo '[f14]';  } try { $x19 = dep(dep()); $x20 = w(); } finally { echo '[f18]';  } } catch(ErrorException $e){ echo '[c13:', substr($e->getMessage(),0,14), ']'; $x21 = $u; } } return dep();  }
function c37(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return ti(1.5); try { try { $x4 = $$n; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; try { $x6 = id($$n); $x7 = [id($u ?? 3), $u]; } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } try { echo json_encode(dep()); echo json_encode(cat($u ?? 3, $$n . (string)$u)); } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']'; try { try { $x13 = [$u, $o->np]; echo 'e14'; } finally { echo '[f12]';  } } finally { echo '[f11]';  } } finally { echo '[f8]';  } try { echo json_encode('lit' . ti(1.5)); } catch(ErrorException $e){ echo '[c15:', substr($e->getMessage(),0,14), ']';  }  }
function c38(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ echo 'e2'; } echo json_encode(cat(dep($a['k']), 'lit'));  }
function c39(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = (string)$u; try { $x3 = dep(); echo json_encode($u); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; echo json_encode($u); } finally { echo '[f2]'; $x6 = $o->np; } return w(); return dep(dep($o->np));  }
function c40(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode(id(cat(w(), ti(1.5)))); try { echo json_encode("5 a"+1); try { try { $x6 = tw(); $x7 = $a['k']; } finally { echo '[f5]';  } echo json_encode(tt(tw())); } finally { echo '[f4]'; echo 'e9'; } } finally { echo '[f2]';  } echo 'e10'; echo 'e11';  }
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
