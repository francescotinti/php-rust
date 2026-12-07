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
function c1(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; echo json_encode($u); foreach([1,2] as $i){ return id($u ?? 3); }  }
function c2(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; return dep(tw());  }
function c3(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return tt(2.5); try { echo 'e3'; return tt(2.5); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; $x5 = "5 a"+1; } finally { echo '[f2]';  }  }
function c4(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return tt(2.5); if (id("5 a"+1)) { $x3 = cat(id((string)$u), [ti(1.5) . 'lit', id($u)]); } $x4 = [id(tt(2.5)), $d . "5 a"+1 . tt(2.5)]; try { $x6 = $d; } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']'; $x7 = tt(dep(ti(1.5))); } finally { echo '[f5]';  }  }
function c5(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return cat(tt(cat($$n, $u ?? 3)), id(w()) . (string)$u); try { if (dep(ti(1.5))) { foreach([1,2] as $i){ echo json_encode('lit'); } } try { echo json_encode($$n); } finally { echo '[f6]';  } } finally { echo '[f2]';  }  }
function c6(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = $u; echo 'e2'; try { if ($d) { try { $x6 = $$n . $u ?? 3; return cat(id("5 a"+1) . dep($$n), $$n); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']'; $x8 = $u; } } $x9 = $u; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  }  }
function c7(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if ($d) { try { echo 'e3'; return w(); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; $x5 = tt(id($$n)); } } if ((string)$u) { $x7 = dep(); }  }
function c8(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if (tw()) { echo 'e2'; } return [$a['k'], $o->np];  }
function c9(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ echo json_encode($u); } echo json_encode(id('lit' . cat(tw(), tw()))); return dep($u);  }
function c10(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo json_encode([$a['k'], dep(ti(1.5))]); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } echo 'e3';  }
function c11(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode($o->np); echo json_encode($u); try { return dep($$n); $x5 = "5 a"+1; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  }  }
function c12(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; if ([[$a['k'], $$n], tt($a['k'])]) { try { return cat(ti(1.5), $o->np); echo json_encode([$a['k'], dep()]); } finally { echo '[f3]';  } } try { try { echo 'e8'; } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']'; try { $x10 = $u; } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f7]'; $x11 = $o->np; } try { echo json_encode($d); echo json_encode([dep(w()), tt(id("5 a"+1))]); } catch(ErrorException $e){ echo '[c12:', substr($e->getMessage(),0,14), ']'; try { $x16 = tt([id($u), $a['k'] . dep()]); } finally { echo '[f15]';  } } finally { echo '[f12]';  } } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  }  }
function c13(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $x2 = dep($o->np . $u ?? 3); echo json_encode($o->np . tt($u)); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } return [w(), cat((string)$u, id(w()))];  }
function c14(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode(cat($o->np, id('lit') . cat(tw(), $$n))); return dep(cat($u, id(w())));  }
function c15(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { if (ti(1.5)) { echo json_encode(cat($$n, [ti(1.5), $o->np])); } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } echo 'e4'; try { echo 'e6'; } finally { echo '[f5]';  }  }
function c16(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { $x3 = cat([[w(), $u], tw() . $u], (string)$u); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f1]';  } foreach([1,2] as $i){ $x5 = id(w()) . $u ?? 3 . $u . $u; }  }
function c17(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return [tt($a['k']), tw() . $u]; return $u . $u ?? 3;  }
function c18(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { return dep(); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } try { try { if ((string)$u) { $x6 = (string)$u; } } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f3]';  } return dep($o->np);  }
function c19(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return $u; try { return dep(); try { $x5 = $a['k']; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; try { $x7 = tw() . $$n . (string)$u . $u; echo json_encode($u ?? 3); } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']'; echo 'e9'; } }  }
function c20(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { return tt([cat((string)$u, $u), ti(1.5)]); echo json_encode(id(dep([$u, dep()]))); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; try { return $u ?? 3; $x6 = [ti(1.5), $u . $a['k']]; } finally { echo '[f4]';  } } echo json_encode($a['k']);  }
function c21(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $x2 = id(cat($u ?? 3, $a['k'])); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } try { return id($d . w()); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; if (id(id(dep()))) { $x6 = tw(); } }  }
function c22(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = ti(1.5); $x2 = $u; return 'lit'; try { return tt(dep(w())); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  }  }
function c23(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ echo json_encode(cat($u, tw() . $$n) . $u); } $x3 = $u;  }
function c24(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return [$u, tt((string)$u . $u)]; try { echo json_encode($u ?? 3); } finally { echo '[f2]';  } $x4 = "5 a"+1; echo json_encode(cat($$n, w()));  }
function c25(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = cat(tt(2.5), $a['k']); echo json_encode('lit');  }
function c26(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo json_encode(dep()); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } $x3 = cat($u, 'lit'); echo json_encode([dep(), 'lit']); try { try { foreach([1,2] as $i){ echo 'e8'; } echo 'e9'; } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } foreach([1,2] as $i){ try { $x12 = tt($d); echo 'e13'; } catch(ErrorException $e){ echo '[c11:', substr($e->getMessage(),0,14), ']'; echo json_encode($u); } } } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  }  }
function c27(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode((string)$u); try { $x3 = cat("5 a"+1, tt(id($u))); echo json_encode([ti(1.5), 'lit']); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } try { try { $x7 = dep(); echo json_encode($u); } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } $x9 = 'lit'; } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f5]';  } try { return "5 a"+1; } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f10]';  }  }
function c28(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $x2 = (string)$u; echo json_encode('lit'); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } foreach([1,2] as $i){ foreach([1,2] as $i){ try { $x7 = tt(2.5); echo json_encode(tt(id('lit') . $$n)); } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } } } echo json_encode($d); return 'lit';  }
function c29(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; try { return w(); $x4 = $d; } finally { echo '[f2]';  } $x5 = $u; if ([tw(), $o->np] . dep(dep())) { if (tt(2.5)) { return dep(); } }  }
function c30(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if (dep(tw())) { $x2 = cat($a['k'], (string)$u . "5 a"+1); } return cat(tt($$n), $o->np);  }
function c31(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $x2 = [dep(tt(w())), $d]; } finally { echo '[f1]';  } try { foreach([1,2] as $i){ if ([tw() . $$n, 'lit' . "5 a"+1]) { echo json_encode(id(tt(2.5) . id('lit'))); } } echo 'e7'; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } echo 'e8'; echo json_encode(cat($u, id([(string)$u, (string)$u])));  }
function c32(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { try { echo json_encode($o->np); $x5 = tw(); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; return [(string)$u, $d]; } finally { echo '[f2]';  } try { if (dep()) { return id(cat(cat(w(), 'lit'), 'lit')); } } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } echo 'e10'; return cat(w(), id(cat($$n, $u)));  }
function c33(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo json_encode($u); try { echo json_encode(id("5 a"+1)); echo json_encode(id(cat('lit', cat($d, $u)))); } finally { echo '[f3]';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } try { echo 'e7'; } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f6]';  } $x8 = 'lit'; return 'lit';  }
function c34(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ try { try { $x4 = dep() . [ti(1.5), $$n]; $x5 = $d; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } $x6 = id("5 a"+1); } finally { echo '[f2]';  } } $x7 = "5 a"+1; return dep(); $x9 = tw();  }
function c35(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ echo 'e2'; } echo json_encode($u); try { echo json_encode([$o->np, [$d, dep($u)]]); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; foreach([1,2] as $i){ echo json_encode(tt(2.5)); } } finally { echo '[f4]';  }  }
function c36(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode((string)$u); return $a['k']; foreach([1,2] as $i){ echo json_encode([[(string)$u . $u ?? 3, tw()], $a['k'] . [$u, tw()]]); } $x5 = $u ?? 3 . $o->np;  }
function c37(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if (cat(id($u ?? 3), ti(1.5) . $u ?? 3)) { echo 'e2'; } try { echo json_encode(['lit', $u]); echo json_encode(id($$n)); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; echo json_encode([$u, dep("5 a"+1)] . ti(1.5)); } finally { echo '[f3]';  } $x7 = tt($u); return dep();  }
function c38(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return dep(id(dep())); return id($a['k']); try { try { echo 'e5'; $x6 = $u ?? 3 . id(dep()); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f3]';  }  }
function c39(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { return [$$n, 'lit']; if ('lit') { try { $x5 = $o->np; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; $x6 = tw(); } } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } try { $x8 = $u; $x9 = id([id(ti(1.5)), id(tt(2.5))]); } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']'; echo 'e10'; }  }
function c40(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode($$n); try { echo json_encode(dep(tt(2.5))); $x4 = id($o->np); } finally { echo '[f2]';  }  }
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
