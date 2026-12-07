<?php
class L { static $log=[]; static $mode='throw'; static $n=0; }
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
function c1(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return tt(dep(id(tw()))); echo json_encode($u ?? 3);  }
function c2(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; if (dep()) { try { echo json_encode($u); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]'; try { $x6 = dep(); return dep([tt(2.5), dep($u ?? 3)]); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f5]';  } } } try { return (string)$u; try { try { $x12 = (string)$u . cat($u ?? 3, 'lit') . id(cat($u ?? 3, (string)$u)); echo json_encode($d); } catch(ErrorException $e){ echo '[c11:', substr($e->getMessage(),0,14), ']';  } return (string)$u . $o->np; } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f8]'; $x15 = "5 a"+1; }  }
function c3(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ try { try { $x4 = id((string)$u); $x5 = (string)$u; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; $x6 = id(id(tt(2.5) . $u ?? 3)); } finally { echo '[f3]';  } foreach([1,2] as $i){ return tt('lit' . $u ?? 3); } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } } return $o->np; try { $x11 = $d; } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']';  } echo 'e12';  }
function c4(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo json_encode(dep($u)); $x3 = ti(1.5); } finally { echo '[f1]';  } try { try { echo json_encode(dep($u ?? 3)); if (['lit', cat($u, ti(1.5))]) { echo 'e8'; } } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } try { try { echo json_encode($$n); $x12 = tw(); } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']'; $x13 = $u; } } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; echo json_encode(dep("5 a"+1)); } foreach([1,2] as $i){ return id($u . $u ?? 3 . $u ?? 3); } echo 'e17';  }
function c5(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = $d; try { foreach([1,2] as $i){ try { $x5 = $u; echo json_encode($o->np . tt($d)); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; echo 'e7'; } } try { if (dep(dep()) . $a['k'] . ti(1.5)) { echo 'e10'; } foreach([1,2] as $i){ return $d; } } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']'; $x13 = [$d, id($d)]; } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; echo json_encode(tw()); } finally { echo '[f2]';  } try { foreach([1,2] as $i){ try { echo json_encode($u . [$a['k'], tw()] . ['lit', $d]); } finally { echo '[f17]'; echo json_encode($u); } } echo json_encode(cat("5 a"+1, tt(2.5))); } catch(ErrorException $e){ echo '[c15:', substr($e->getMessage(),0,14), ']';  } echo 'e21';  }
function c6(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode(id(dep(id(ti(1.5))))); return $u . id($u . $u);  }
function c7(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; echo json_encode("5 a"+1); try { $x4 = $u; try { echo 'e6'; } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  }  }
function c8(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo json_encode($u ?? 3); foreach([1,2] as $i){ $x4 = id($o->np); } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } echo json_encode(cat(tt(id(ti(1.5))), cat('lit', dep(dep())))); try { return dep(tt(2.5)); } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f6]'; try { return [ti(1.5), (string)$u]; } finally { echo '[f8]';  } } $x10 = tw() . $d;  }
function c9(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode(ti(1.5) . (string)$u); foreach([1,2] as $i){ $x3 = dep(); } echo json_encode((string)$u); echo 'e5';  }
function c10(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; $x2 = $u; try { return $u; echo json_encode([$a['k'], tt(2.5) . w()]); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  }  }
function c11(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode(id($u)); try { echo 'e3'; } finally { echo '[f2]';  } echo json_encode($u); echo 'e5';  }
function c12(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode(dep(id('lit' . w()))); echo 'e2'; $x3 = 'lit';  }
function c13(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo 'e2'; try { echo 'e4'; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; echo json_encode('lit' . $u ?? 3); } finally { echo '[f3]';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; echo 'e6'; } finally { echo '[f1]';  } echo 'e7'; foreach([1,2] as $i){ try { $x10 = id(dep('lit')); return dep($o->np); } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']'; $x12 = id($u) . id($u ?? 3); } } echo json_encode($u ?? 3);  }
function c14(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = dep(); try { echo json_encode($u); } finally { echo '[f2]';  } try { $x5 = tt(tt(2.5)) . 'lit'; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]';  }  }
function c15(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $x2 = id(id(cat(tt(2.5), tt(2.5)))); try { echo json_encode(id(dep())); try { echo 'e6'; } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f5]';  } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } if (id(tw()) . "5 a"+1) { return w() . $d . cat($d, "5 a"+1) . w(); } if (tt(2.5)) { try { try { echo json_encode(tt(ti(1.5))); } catch(ErrorException $e){ echo '[c11:', substr($e->getMessage(),0,14), ']';  } echo 'e13'; } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']';  } } echo json_encode([[$$n, dep()], tt(2.5) . $o->np] . [[tw(), $u ?? 3], cat(tt(2.5), $u)]);  }
function c16(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { foreach([1,2] as $i){ $x3 = $u ?? 3; } if (id(dep(tw()))) { echo json_encode(cat("5 a"+1, tt(id('lit')))); } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } return dep() . id($$n); $x7 = tt(2.5);  }
function c17(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { try { echo json_encode(ti(1.5) . tt(2.5)); } finally { echo '[f3]';  } try { $x6 = tt(2.5); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } try { echo json_encode($o->np); return id(cat(tt(2.5), cat(tt(2.5), $$n))); } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f1]';  } return $$n;  }
function c18(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = tt(2.5); echo 'e2'; try { echo 'e4'; return $d; } finally { echo '[f3]'; echo 'e6'; } return w();  }
function c19(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode(['lit', tt(2.5)]); $x2 = $$n; $x3 = tt(w());  }
function c20(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo json_encode($u ?? 3); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } echo json_encode(id($u ?? 3));  }
function c21(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode(dep([$u . $$n, (string)$u . $o->np])); if ('lit') { echo json_encode(ti(1.5)); } foreach([1,2] as $i){ echo 'e5'; } foreach([1,2] as $i){ return 'lit'; }  }
function c22(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { foreach([1,2] as $i){ echo json_encode((string)$u); } } finally { echo '[f2]'; echo json_encode((string)$u . tt("5 a"+1)); } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } return 'lit'; try { return tt($$n); } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']'; echo json_encode($d); } finally { echo '[f7]';  }  }
function c23(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return ti(1.5); return cat('lit', $d); echo json_encode($o->np . id($u));  }
function c24(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return cat(id(id($u)), (string)$u); return $u; $x3 = dep(cat(id((string)$u), cat("5 a"+1, tw())));  }
function c25(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ try { try { $x4 = dep((string)$u); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } return [cat("5 a"+1, 'lit'), dep([ti(1.5), (string)$u])]; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; try { $x7 = $u . $a['k']; } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']'; $x8 = (string)$u; } } finally { echo '[f2]';  } } foreach([1,2] as $i){ try { return [cat($u ?? 3, (string)$u), dep(dep()) . $d]; } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']';  } } echo json_encode("5 a"+1); echo json_encode(id(id((string)$u)));  }
function c26(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = [$d, [$$n, $o->np] . dep(dep())]; echo json_encode([tt([$u, tt(2.5)]), tt($u ?? 3)]); echo 'e3'; $x4 = cat((string)$u, cat(tt(2.5), dep($$n)));  }
function c27(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return cat((string)$u, $$n . w()); return id(id("5 a"+1));  }
function c28(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; echo json_encode(ti(1.5)); try { try { $x5 = dep((string)$u); $x6 = tw(); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]';  } try { $x8 = tt(2.5) . $d; try { echo json_encode("5 a"+1); $x11 = [$d, $d] . ti(1.5) . 'lit'; } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  }  }
function c29(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { return $d; $x3 = dep($$n) . 'lit'; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } try { echo 'e5'; $x6 = id('lit'); } finally { echo '[f4]';  } echo 'e7';  }
function c30(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = id(cat(tt(ti(1.5)), ti(1.5))); try { $x3 = tt(2.5); try { try { $x6 = dep(dep($d)); $x7 = cat(dep(cat($d, $u ?? 3)), cat(w(), ti(1.5) . dep())); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f5]'; $x8 = $o->np; } } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; echo json_encode(dep()); } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } $x10 = [$u ?? 3, $d]; return "5 a"+1;  }
function c31(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { return w(); return cat(id($o->np), id(cat(dep(), $u ?? 3))); } finally { echo '[f2]'; echo 'e5'; } try { echo json_encode(cat(id("5 a"+1), $u)); return id(id($d)) . ["5 a"+1, (string)$u]; } finally { echo '[f6]'; echo 'e9'; } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } try { foreach([1,2] as $i){ echo json_encode(tw()); } $x13 = id(id($u ?? 3)); } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']'; return $o->np; } try { try { echo json_encode(tt(2.5)); $x18 = [dep(), $u ?? 3]; } finally { echo '[f16]';  } } finally { echo '[f15]';  } echo json_encode($u);  }
function c32(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { return "5 a"+1; } finally { echo '[f1]';  } echo json_encode('lit');  }
function c33(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode("5 a"+1); try { if ([$a['k'], (string)$u]) { if ($u ?? 3) { $x5 = tw(); } } echo json_encode($o->np); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } return id(id((string)$u)); try { $x9 = $a['k']; try { $x11 = $o->np . dep($a['k']); } finally { echo '[f10]';  } } finally { echo '[f8]';  }  }
function c34(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = dep(tw()); return tt(2.5); try { $x4 = w(); try { echo json_encode(cat($d, $$n)); } finally { echo '[f5]';  } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } try { try { foreach([1,2] as $i){ echo json_encode(dep(dep())); } try { $x12 = $u ?? 3; $x13 = dep(ti(1.5)); } catch(ErrorException $e){ echo '[c11:', substr($e->getMessage(),0,14), ']'; $x14 = cat($u ?? 3, id(tw())); } } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f8]';  } } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']'; return ['lit', cat(ti(1.5), id($u))]; } finally { echo '[f7]';  }  }
function c35(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode([dep(cat($u, tw())), id(cat($u, 'lit'))]); return cat([$$n, $u . (string)$u], w());  }
function c36(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { if (cat([$u, $d], dep($u))) { echo json_encode(w()); } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } $x4 = [$$n, id([$u, $a['k']])];  }
function c37(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode([cat($u, $o->np), dep(tw())] . (string)$u); $x2 = cat($u, cat(dep("5 a"+1), w() . $u ?? 3)); echo json_encode(id((string)$u)); echo json_encode(tt(ti(1.5)));  }
function c38(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ try { if (w()) { return [tw(), $o->np]; } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } } return $u;  }
function c39(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; if ($$n . id($u)) { try { try { echo json_encode(dep()); echo json_encode([tt(2.5), dep("5 a"+1) . $u ?? 3]); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } $x7 = [tt(2.5), tt(tt((string)$u))]; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; if ($u) { $x9 = (string)$u; } } } if (dep([tt(2.5), w()])) { return id(dep(dep("5 a"+1))); } return $o->np;  }
function c40(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return cat((string)$u, 'lit'); echo json_encode(dep());  }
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
