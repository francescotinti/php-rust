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
function c1(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; echo 'e2';  }
function c2(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return 'lit'; echo 'e2'; try { return "5 a"+1; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  }  }
function c3(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { foreach([1,2] as $i){ $x4 = w(); } try { return cat(["5 a"+1, tt(2.5)] . $u ?? 3 . (string)$u, tt(2.5)); } finally { echo '[f5]';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } $x7 = cat(id(cat($d, $u ?? 3)), cat(["5 a"+1, "5 a"+1], tt(2.5))); } finally { echo '[f1]';  } echo json_encode(dep((string)$u)); echo json_encode(cat($u ?? 3, $$n) . $$n);  }
function c4(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { try { $x4 = id([[w(), 'lit'], cat($a['k'], tt(2.5))]); $x5 = [cat($o->np, tw()), [$u ?? 3, tt(2.5)] . dep()]; } finally { echo '[f3]';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]'; try { echo json_encode($u); } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']'; echo json_encode(tw()); } finally { echo '[f6]';  } } try { try { $x11 = $u ?? 3; } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f10]';  } } finally { echo '[f9]'; try { $x13 = cat($u . $u ?? 3, [ti(1.5), "5 a"+1]) . w(); echo json_encode($a['k'] . $$n . [$o->np, $u]); } catch(ErrorException $e){ echo '[c12:', substr($e->getMessage(),0,14), ']';  } } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } $x15 = $u; try { $x17 = dep($a['k']); $x18 = $u ?? 3; } catch(ErrorException $e){ echo '[c16:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f16]';  }  }
function c5(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { if (id(ti(1.5))) { if (cat([tt(2.5), $d], $d . 'lit')) { echo json_encode($$n); } } if (["5 a"+1, ["5 a"+1, $d]]) { try { echo json_encode($u); } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } echo json_encode(tw()); try { try { if (tw()) { echo 'e12'; } } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']';  } try { try { $x15 = tt([ti(1.5), $d]); } catch(ErrorException $e){ echo '[c14:', substr($e->getMessage(),0,14), ']'; echo 'e16'; } finally { echo '[f14]';  } echo 'e17'; } finally { echo '[f13]';  }  }
function c6(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo 'e2'; } finally { echo '[f1]';  } if ("5 a"+1) { echo json_encode(dep(tt(w()))); } if (dep()) { return $a['k']; }  }
function c7(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if (tw()) { try { try { echo 'e4'; $x5 = cat(tt(tt(2.5)), ti(1.5)); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } echo 'e6'; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; echo json_encode([id(ti(1.5)), id(cat((string)$u, $$n))]); } } return tt(2.5); try { try { echo 'e11'; } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f10]';  } } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']'; return $u; } $x13 = dep();  }
function c8(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return tt(dep()); return w();  }
function c9(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = $$n; echo json_encode(id($d)); $x3 = $u ?? 3 . id((string)$u . $u);  }
function c10(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = dep(tt($o->np) . id(dep())); try { echo json_encode(id($u ?? 3)); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } foreach([1,2] as $i){ try { echo json_encode(tw()); return tt(2.5) . $$n; } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f5]';  } } $x8 = cat(tt($$n), [$u, ti(1.5)]);  }
function c11(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { try { return 'lit'; return dep(); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } return "5 a"+1; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } try { try { return id($u); } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']'; $x10 = $a['k']; } } finally { echo '[f7]';  } try { try { echo 'e13'; return "5 a"+1; } catch(ErrorException $e){ echo '[c12:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f12]';  } } catch(ErrorException $e){ echo '[c11:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f11]';  }  }
function c12(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ return id($a['k']); } echo json_encode(id(id(id(w())))); $x4 = dep(tt($u)); try { return $u . tt(2.5); $x7 = tt(cat($a['k'], $a['k'])); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']'; return tt(dep()); }  }
function c13(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode(w()); echo json_encode(id(id(tt(2.5)))); try { $x4 = tt(ti(1.5)); } finally { echo '[f3]';  }  }
function c14(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { return id(id($$n . tw())); try { try { $x5 = $d; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } return 'lit'; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } try { foreach([1,2] as $i){ return cat(dep($u), id('lit')); } return ti(1.5); } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']'; $x11 = tw(); } finally { echo '[f7]';  } try { $x13 = $d; echo json_encode(id(dep())); } catch(ErrorException $e){ echo '[c12:', substr($e->getMessage(),0,14), ']'; $x15 = (string)$u . 'lit'; } finally { echo '[f12]';  } foreach([1,2] as $i){ try { try { echo 'e19'; echo json_encode(dep()); } catch(ErrorException $e){ echo '[c18:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f18]'; echo 'e21'; } $x22 = dep(); } catch(ErrorException $e){ echo '[c17:', substr($e->getMessage(),0,14), ']'; $x23 = $u ?? 3; } }  }
function c15(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return $u . cat($u ?? 3, $u); foreach([1,2] as $i){ try { echo json_encode((string)$u); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } } try { if ($u ?? 3) { try { $x8 = tt($u ?? 3); $x9 = $u ?? 3; } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']'; echo 'e10'; } } $x11 = $$n; } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } try { try { if (tt(2.5)) { $x15 = id($a['k']); } } catch(ErrorException $e){ echo '[c13:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f13]';  } $x16 = 'lit'; } catch(ErrorException $e){ echo '[c12:', substr($e->getMessage(),0,14), ']';  }  }
function c16(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return $a['k']; echo 'e2';  }
function c17(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode(tw()); foreach([1,2] as $i){ foreach([1,2] as $i){ try { $x5 = dep($u ?? 3); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; echo json_encode(id(w())); } finally { echo '[f4]';  } } } echo json_encode($u ?? 3); $x8 = cat(dep($d) . id($$n), cat([dep(), (string)$u], 'lit'));  }
function c18(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode($o->np . $$n); try { try { try { echo json_encode((string)$u); echo json_encode(dep()); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]';  } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; foreach([1,2] as $i){ echo json_encode(cat(id(tt((string)$u)), tw())); } } echo 'e9'; } finally { echo '[f2]';  }  }
function c19(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode($d); return id(id(dep(tw()))); try { $x4 = dep([$$n . w(), id($$n)]); $x5 = [$u, cat(dep($o->np), ti(1.5))]; } finally { echo '[f3]'; foreach([1,2] as $i){ try { $x8 = "5 a"+1; echo json_encode($$n); } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } } }  }
function c20(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; echo json_encode($a['k']); return 'lit'; echo json_encode(dep());  }
function c21(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = id((string)$u); echo json_encode($u ?? 3); echo 'e3'; $x4 = tt(cat($o->np . $u ?? 3, id((string)$u)));  }
function c22(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { foreach([1,2] as $i){ foreach([1,2] as $i){ return cat(cat(ti(1.5), cat($o->np, $d)), dep(cat($u, $u))); } } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } foreach([1,2] as $i){ try { return dep(ti(1.5)); echo json_encode(id(cat([ti(1.5), $d], [w(), (string)$u]))); } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } } foreach([1,2] as $i){ try { try { $x12 = cat(tw(), tt(id("5 a"+1))); echo 'e13'; } catch(ErrorException $e){ echo '[c11:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f11]';  } echo 'e14'; } finally { echo '[f10]';  } } $x15 = w();  }
function c23(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode($u ?? 3); return $u; return "5 a"+1;  }
function c24(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo json_encode("5 a"+1); foreach([1,2] as $i){ try { echo json_encode("5 a"+1); } finally { echo '[f4]';  } } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } foreach([1,2] as $i){ try { echo json_encode(id(['lit', cat(dep(), $d)])); } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']'; echo 'e9'; } }  }
function c25(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $x2 = $$n; $x3 = [$u, $o->np]; } finally { echo '[f1]'; echo json_encode($u); } foreach([1,2] as $i){ foreach([1,2] as $i){ return $a['k'] . (string)$u; } } try { echo json_encode($a['k']); try { try { echo json_encode(dep($d) . tw()); return id([$d, $d]) . $$n; } finally { echo '[f11]';  } } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f8]';  }  }
function c26(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = dep() . id(cat($u, dep())); echo 'e2'; return tt(2.5);  }
function c27(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ echo 'e2'; } if ($$n) { try { try { echo json_encode(cat((string)$u, dep($d))); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']'; echo json_encode($d); } } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } }  }
function c28(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { echo json_encode('lit'); return $u; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]'; foreach([1,2] as $i){ echo 'e6'; } } try { echo 'e8'; try { $x10 = dep(); return cat($u ?? 3, $a['k']); } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f7]';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; try { echo json_encode($$n); } catch(ErrorException $e){ echo '[c12:', substr($e->getMessage(),0,14), ']'; $x14 = $u; } } echo json_encode(id([$a['k'] . tt(2.5), (string)$u]));  }
function c29(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return cat(dep(), tw()); $x2 = tw(); echo json_encode("5 a"+1); try { echo 'e5'; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; try { echo json_encode(id('lit')); echo json_encode(id($u)); } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']'; echo 'e9'; } }  }
function c30(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = $o->np; foreach([1,2] as $i){ try { return w(); } finally { echo '[f3]';  } } echo 'e5';  }
function c31(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode(id(tw())); try { echo 'e3'; try { $x5 = w(); echo 'e6'; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; echo 'e7'; } finally { echo '[f4]';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } echo 'e8';  }
function c32(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; try { try { try { echo 'e5'; return cat([ti(1.5), "5 a"+1 . $u], dep(tw())); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; $x7 = dep($$n); } if ('lit') { echo json_encode("5 a"+1); } } finally { echo '[f3]';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } $x10 = cat($$n . tt(2.5), $u); echo json_encode(ti(1.5));  }
function c33(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode(tt(cat(ti(1.5), tw()))); echo 'e2'; return ti(1.5); foreach([1,2] as $i){ return id($d); }  }
function c34(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode('lit'); try { echo 'e3'; echo json_encode(cat(cat(ti(1.5), id('lit')), id($d))); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; try { echo 'e6'; $x7 = $a['k']; } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']'; return dep(cat(id($o->np), 'lit')); } finally { echo '[f5]';  } }  }
function c35(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; try { if (dep()) { return $a['k']; } } finally { echo '[f2]';  } echo 'e5'; try { return tt(dep(dep())); return [$u ?? 3, [$u, $o->np]] . tw(); } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  }  }
function c36(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = id(id(dep($u))); return id(ti(1.5)); echo 'e3'; try { return (string)$u; $x6 = $$n . cat(tt(2.5), dep()) . cat(id($a['k']), dep('lit')); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  }  }
function c37(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; echo json_encode(id(dep(w())));  }
function c38(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode($o->np . cat($o->np, $u) . id($a['k'])); if (id(cat(w(), $u))) { return $u; } if ($u ?? 3) { $x5 = [['lit', $a['k']], dep(dep())]; } foreach([1,2] as $i){ echo json_encode(cat($o->np, cat($a['k'], id($o->np)))); }  }
function c39(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = [id(ti(1.5)) . cat((string)$u, (string)$u), $d . dep(w())]; try { echo json_encode([$o->np, cat(id($a['k']), $d)]); $x4 = cat($$n, 'lit'); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  }  }
function c40(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = 'lit'; try { $x3 = id($o->np); $x4 = [dep(id($$n)), (string)$u]; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } echo 'e5'; $x6 = [['lit', $a['k']] . cat('lit', tt(2.5)), $d];  }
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
