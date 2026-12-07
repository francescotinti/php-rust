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
function c1(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = tt($d) . tt("5 a"+1) . "5 a"+1; return dep(cat(tt(2.5), $u)); foreach([1,2] as $i){ $x4 = cat((string)$u, $d); }  }
function c2(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if (w()) { try { $x3 = tt(2.5); } finally { echo '[f2]';  } } $x4 = $u; return $$n;  }
function c3(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ $x2 = cat(tt((string)$u), cat(ti(1.5) . "5 a"+1, $d)); } return cat(id($a['k']), tt($d) . [w(), $u]); $x4 = (string)$u;  }
function c4(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode($o->np); $x2 = [$u, tt(2.5)]; foreach([1,2] as $i){ return $$n; } echo json_encode(id([(string)$u, $o->np] . id(tt(2.5))));  }
function c5(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $x2 = ti(1.5) . w() . tt($u); if ($$n . tw() . $d) { $x4 = tt($$n); } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } echo 'e5'; $x6 = $u ?? 3;  }
function c6(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ try { $x3 = tw(); $x4 = id("5 a"+1); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } } echo json_encode(dep($$n)); if ($a['k']) { return tw(); }  }
function c7(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $x2 = $o->np; } finally { echo '[f1]';  } $x3 = $u; try { try { echo json_encode([[tt(tt(2.5)), [w(), ti(1.5)]], 'lit']); return dep(); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f5]';  } } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]'; try { return dep(dep(id($d))); try { $x11 = id(tw()) . $d; } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f10]';  } } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f8]';  } }  }
function c8(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { return dep() . tt($$n) . tt(tw()); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } try { try { try { $x7 = tt(tw()); $x8 = "5 a"+1; } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f5]';  } } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]';  }  }
function c9(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return id(ti(1.5)); echo json_encode(dep());  }
function c10(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode(dep([(string)$u, $u ?? 3 . $u])); $x2 = tt(2.5) . $a['k'] . dep() . tt('lit'); try { try { try { echo 'e6'; return tw() . $a['k'] . $$n . ti(1.5); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f5]';  } } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]';  } try { echo json_encode((string)$u); } finally { echo '[f8]';  } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; echo json_encode(tw()); }  }
function c11(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = w(); return [tt(2.5), 'lit'];  }
function c12(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { return $u . tt(2.5); foreach([1,2] as $i){ try { echo json_encode(id($o->np)); echo 'e6'; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } } } finally { echo '[f1]';  } try { try { $x9 = $a['k'] . $$n; } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']'; try { return tt(2.5); $x12 = tt(2.5); } finally { echo '[f10]';  } } finally { echo '[f8]';  } return $a['k']; } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']'; try { try { return tt(tt("5 a"+1) . [$d, dep()]); return dep(); } catch(ErrorException $e){ echo '[c15:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f15]'; $x18 = id("5 a"+1); } echo json_encode(dep(ti(1.5)) . $u); } catch(ErrorException $e){ echo '[c14:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f7]';  }  }
function c13(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode(cat(dep($u), (string)$u)); try { foreach([1,2] as $i){ $x4 = $u; } $x5 = tw(); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } try { echo json_encode(tw()); } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f6]';  } if (w()) { try { echo json_encode(cat($u, (string)$u . $$n . w())); } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']'; if (dep()) { $x12 = $u; } } }  }
function c14(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return 'lit'; foreach([1,2] as $i){ $x3 = "5 a"+1; } try { echo json_encode(dep()); try { return dep($u ?? 3); } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f6]';  } } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]';  }  }
function c15(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = dep((string)$u . (string)$u) . $a['k']; try { try { $x4 = id($$n) . [$$n, id($o->np)]; echo 'e5'; } finally { echo '[f3]';  } } finally { echo '[f2]';  }  }
function c16(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { try { $x4 = w(); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } $x5 = [cat($d . $d, 'lit'), dep([$d, $$n])]; } finally { echo '[f2]';  } } finally { echo '[f1]'; try { echo json_encode($o->np); foreach([1,2] as $i){ $x9 = id($o->np); } } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } } $x10 = tw();  }
function c17(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if ($d) { echo json_encode('lit'); } echo 'e3'; return (string)$u; try { return $$n; if (cat($$n, tt(2.5))) { try { echo json_encode(tw()); echo 'e10'; } finally { echo '[f8]'; return ti(1.5) . id($u); } } } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']'; try { foreach([1,2] as $i){ $x14 = $o->np; } } catch(ErrorException $e){ echo '[c12:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f5]';  }  }
function c18(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = 'lit'; echo json_encode(cat(id($d) . dep(), cat($o->np, id(tt(2.5))))); echo 'e3'; try { try { try { $x7 = tw(); $x8 = tt(2.5); } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']'; echo json_encode(cat(dep($u), dep(w())) . [ti(1.5), $o->np]); } echo json_encode($o->np); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  }  }
function c19(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = ti(1.5); echo json_encode(tt(2.5)); if (tw()) { try { $x5 = (string)$u; } finally { echo '[f4]';  } } $x6 = tt(2.5);  }
function c20(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode([tt(tt(w())), id($d)]); $x2 = $o->np . w();  }
function c21(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return tw(); echo json_encode(tw());  }
function c22(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode($u); return $d; return $u; $x4 = $u;  }
function c23(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $x2 = $u; $x3 = cat(ti(1.5), cat(cat($u ?? 3, $d), $u ?? 3)); } finally { echo '[f1]';  } try { return id(tt(cat($u ?? 3, "5 a"+1))); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; $x6 = cat([[(string)$u, tw()], tt(2.5)], dep() . (string)$u); } return $u; return cat(tt($a['k']), cat($u, "5 a"+1)) . $u;  }
function c24(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = dep($$n); $x2 = tt(ti(1.5)); try { echo 'e4'; echo 'e5'; } finally { echo '[f3]';  } try { try { foreach([1,2] as $i){ $x9 = $u ?? 3; } $x10 = dep(); } finally { echo '[f7]';  } try { echo 'e12'; } catch(ErrorException $e){ echo '[c11:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']'; echo 'e13'; }  }
function c25(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if (tw()) { echo json_encode($$n); } echo json_encode(dep());  }
function c26(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return [$u ?? 3, dep(id($$n))]; try { $x3 = [[$a['k'], $o->np] . $u, tw()]; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]'; foreach([1,2] as $i){ try { $x6 = w(); } finally { echo '[f5]';  } } }  }
function c27(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode($u); $x2 = id(cat(id($o->np), cat($$n, $u)));  }
function c28(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode(tt(2.5)); $x2 = [$o->np, [$u . tt(2.5), w()]]; foreach([1,2] as $i){ foreach([1,2] as $i){ try { $x6 = cat($$n, "5 a"+1); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } } } echo json_encode([$d, [dep($u ?? 3), cat($$n, 'lit')]]);  }
function c29(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ return tw(); } try { try { if (id(cat($u, ti(1.5)))) { echo json_encode($d); } echo json_encode((string)$u); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]';  } $x8 = id(id(dep($u ?? 3))); } finally { echo '[f3]';  }  }
function c30(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = w(); try { return [dep(tw()), 'lit']; echo json_encode(w()); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } echo json_encode(['lit', [(string)$u, $$n]]);  }
function c31(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo 'e2'; try { echo json_encode(id(ti(1.5)) . cat($$n, "5 a"+1) . (string)$u); if (dep() . $a['k']) { $x6 = "5 a"+1; } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } if ($a['k']) { echo json_encode(dep("5 a"+1)); } return dep(dep((string)$u) . $$n);  }
function c32(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo json_encode(dep()); try { return id((string)$u . $u ?? 3); } finally { echo '[f3]';  } } finally { echo '[f1]';  } $x5 = ti(1.5); return [$u, cat(id($u), dep((string)$u))];  }
function c33(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { return $u; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } return $$n . id(tw() . dep()); echo json_encode(dep([tt(dep()), id($u)])); try { $x6 = tt(cat($u, [ti(1.5), $o->np])); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  }  }
function c34(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode("5 a"+1); echo 'e2'; try { echo 'e4'; foreach([1,2] as $i){ try { $x7 = dep($u) . $u; } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } } } finally { echo '[f3]';  } try { return cat(id($o->np), cat([$d, tt(2.5)], dep())); } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']';  }  }
function c35(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode(id(id(cat(tt(2.5), tt(2.5))))); foreach([1,2] as $i){ $x3 = ti(1.5); } $x4 = dep($o->np); try { foreach([1,2] as $i){ $x7 = dep($u) . $u; } } finally { echo '[f5]';  }  }
function c36(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode(cat(cat(id(ti(1.5)), id(ti(1.5))), cat((string)$u, $u))); try { echo json_encode(dep($$n)); echo json_encode(id($u . $a['k']) . (string)$u); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; $x5 = id("5 a"+1 . 'lit'); } try { echo 'e7'; } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']'; $x8 = dep(); } finally { echo '[f6]'; try { echo 'e10'; } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']';  } }  }
function c37(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { return [[$a['k'], w()], $u ?? 3 . 'lit'] . dep() . tt(2.5) . "5 a"+1; try { $x4 = id(tt(2.5)) . "5 a"+1; $x5 = tw(); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } try { echo json_encode(dep()); if ($u) { if ("5 a"+1) { $x10 = [$o->np, $$n]; } } } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  }  }
function c38(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return $u; return (string)$u; return [cat(tw(), tw()), ["5 a"+1, tt(ti(1.5))]];  }
function c39(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { echo 'e3'; } finally { echo '[f2]';  } } finally { echo '[f1]';  } return $a['k']; echo json_encode(dep() . $o->np); echo json_encode(['lit', 'lit' . cat($u, 'lit')]);  }
function c40(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return tw(); $x2 = id((string)$u);  }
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
