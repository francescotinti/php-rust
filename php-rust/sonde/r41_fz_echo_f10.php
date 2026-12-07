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
function c1(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode(cat(tt($o->np . $u), dep([$$n, $a['k']]))); try { return id(tt('lit')) . id($a['k']); } finally { echo '[f2]';  } return $a['k'] . tt(2.5);  }
function c2(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; try { return tt(2.5); $x4 = [id(id($d)), $u ?? 3]; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; try { try { $x7 = dep(); echo json_encode(dep()); } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f5]';  } } finally { echo '[f2]';  }  }
function c3(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode(tt((string)$u . $$n . [(string)$u, $u])); echo json_encode("5 a"+1);  }
function c4(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode($o->np); return $d; $x3 = dep($a['k']);  }
function c5(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { $x3 = $o->np; return 'lit'; } finally { echo '[f2]';  } echo json_encode(cat(dep($o->np), $d)); } finally { echo '[f1]';  } try { $x7 = id([$u ?? 3, $u]); $x8 = dep(w()); } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']'; try { return $o->np; try { $x12 = id(tt(2.5)); } finally { echo '[f11]'; echo json_encode(tt(tt(cat((string)$u, tw())))); } } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']';  } } try { try { $x16 = cat(cat(dep(), id($o->np)), dep([(string)$u, dep()])); echo 'e17'; } finally { echo '[f15]'; try { echo json_encode([ti(1.5), tt(tt(dep()))]); } catch(ErrorException $e){ echo '[c18:', substr($e->getMessage(),0,14), ']'; echo json_encode(id("5 a"+1)); } finally { echo '[f18]';  } } return $u; } catch(ErrorException $e){ echo '[c14:', substr($e->getMessage(),0,14), ']'; echo json_encode(cat($u, $o->np)); }  }
function c6(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return tt(tw()) . $o->np; foreach([1,2] as $i){ echo json_encode(w()); } try { $x5 = ['lit', $a['k']]; return w(); } finally { echo '[f4]';  }  }
function c7(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return tt([$$n, $$n]); return [[cat(tt(2.5), "5 a"+1), $u], (string)$u]; try { echo 'e4'; try { try { echo json_encode($o->np . tt(2.5)); } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f5]';  } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; echo 'e8'; } finally { echo '[f3]'; try { $x10 = tt(w()); } finally { echo '[f9]';  } } return "5 a"+1 . $d;  }
function c8(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = id(tt($u ?? 3) . tw()); echo json_encode(id(id($u)));  }
function c9(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; if (w()) { foreach([1,2] as $i){ try { $x5 = cat(ti(1.5), [(string)$u, $u ?? 3] . ti(1.5)); } finally { echo '[f4]';  } } } echo json_encode(id((string)$u));  }
function c10(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = $o->np; echo 'e2'; $x3 = $u ?? 3; echo json_encode($d);  }
function c11(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = id(dep($u ?? 3) . $u); foreach([1,2] as $i){ try { foreach([1,2] as $i){ $x5 = id(cat("5 a"+1, dep())) . [tt('lit'), cat(tw(), dep())]; } echo 'e6'; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; try { return id($u ?? 3); } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']'; echo json_encode(["5 a"+1, id($d)]); } } }  }
function c12(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { foreach([1,2] as $i){ $x3 = cat(cat(w(), (string)$u), dep('lit')) . ti(1.5); } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } if (id([ti(1.5), "5 a"+1])) { echo json_encode($u); } echo json_encode(dep($u ?? 3));  }
function c13(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { echo json_encode(dep()); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; return tt(tw()); } finally { echo '[f2]';  } try { $x6 = tt(cat(id($u), tt($o->np))); foreach([1,2] as $i){ $x8 = $d; } } finally { echo '[f5]'; return w() . $$n; } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } try { echo 'e11'; } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']'; try { return $$n; } catch(ErrorException $e){ echo '[c12:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f12]';  } } finally { echo '[f10]';  } $x14 = 'lit';  }
function c14(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode(id($u ?? 3)); try { try { return $u ?? 3; if ($$n) { $x6 = (string)$u; } } finally { echo '[f3]';  } echo json_encode(dep()); } finally { echo '[f2]';  } if (id(tw())) { try { if ('lit') { echo 'e11'; } } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']';  } } echo 'e12';  }
function c15(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { foreach([1,2] as $i){ $x4 = id(tt(dep()) . $d); } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } } finally { echo '[f1]';  } $x5 = w();  }
function c16(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $x2 = $$n; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } foreach([1,2] as $i){ echo 'e4'; } echo json_encode($o->np);  }
function c17(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { try { $x4 = dep(w()); echo 'e5'; } finally { echo '[f3]';  } return "5 a"+1; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } return dep("5 a"+1); } finally { echo '[f1]'; return dep(); } try { try { try { $x12 = "5 a"+1; } catch(ErrorException $e){ echo '[c11:', substr($e->getMessage(),0,14), ']';  } $x13 = $u; } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']'; try { try { echo 'e16'; } finally { echo '[f15]';  } } catch(ErrorException $e){ echo '[c14:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f14]';  } } finally { echo '[f9]';  }  }
function c18(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ try { try { $x4 = tt(2.5) . id(cat($a['k'], ti(1.5))); echo json_encode("5 a"+1); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f2]';  } } $x6 = [tt(tt(2.5)), tt($$n)] . tt($$n); echo 'e7';  }
function c19(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if (id(cat($d, tw()))) { echo 'e2'; } try { try { $x5 = $o->np; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } echo json_encode(w()); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } try { $x8 = id(tt($o->np)); } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']'; echo json_encode(id($a['k'])); }  }
function c20(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { echo json_encode(id(tt(2.5))); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]'; echo 'e4'; } foreach([1,2] as $i){ $x6 = "5 a"+1; } } finally { echo '[f1]';  } try { echo json_encode(tt(dep(dep(dep())))); echo json_encode(id($u)); } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']'; try { $x11 = tt(ti(1.5)); } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f10]';  } } finally { echo '[f7]';  }  }
function c21(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { echo 'e3'; return id(id("5 a"+1)); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } echo json_encode(tw()); echo 'e6'; try { try { echo json_encode([dep([$d, $o->np]), [$u ?? 3, $o->np]]); } finally { echo '[f8]';  } } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  }  }
function c22(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ return $$n; } $x3 = $u; $x4 = ti(1.5);  }
function c23(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode(dep($u)); try { return [$a['k'], [$u . $u, dep(dep())]]; echo json_encode(id(tt([$$n, $$n]))); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } if ('lit') { echo json_encode($o->np . tt(2.5)); }  }
function c24(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return [tt($$n), $o->np . "5 a"+1 . 'lit']; return $a['k']; echo json_encode(id($$n)); return id($o->np);  }
function c25(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if (dep('lit' . tt(2.5))) { echo 'e2'; } try { try { if ($d) { echo json_encode(dep()); } echo json_encode(dep(cat(dep(), $u . $$n))); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]';  } return dep(tt(cat(w(), $u ?? 3))); } finally { echo '[f3]'; return w(); } echo json_encode(dep($o->np . $o->np)); echo json_encode([dep($a['k']), [['lit', $u], dep($u ?? 3)]]);  }
function c26(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { return $u; try { echo json_encode(dep($$n)); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } return dep("5 a"+1 . cat($$n, tw())); $x6 = $u;  }
function c27(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo json_encode($a['k']); } finally { echo '[f1]';  } $x3 = w(); try { $x5 = $u ?? 3; } finally { echo '[f4]';  }  }
function c28(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo json_encode('lit'); echo json_encode(tt(2.5)); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } return $$n;  }
function c29(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode(id(cat($a['k'], tt("5 a"+1)))); echo json_encode('lit'); echo 'e3'; try { try { echo 'e6'; return [$d, tw()]; } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']'; echo json_encode("5 a"+1); } finally { echo '[f5]';  } try { if ('lit') { $x11 = dep(); } } finally { echo '[f9]'; $x12 = cat(tt(dep(ti(1.5))), $u ?? 3); } } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]';  }  }
function c30(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if ("5 a"+1) { echo json_encode("5 a"+1); } foreach([1,2] as $i){ echo json_encode(dep(id(dep()) . id(tw()))); } foreach([1,2] as $i){ try { $x7 = tt(dep(tt($a['k']))); try { echo json_encode($d); return tt($a['k']); } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f6]';  } } $x11 = $$n;  }
function c31(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode(dep(tt(["5 a"+1, 'lit']))); try { try { echo 'e4'; foreach([1,2] as $i){ $x6 = dep(); } } finally { echo '[f3]';  } echo json_encode(tw()); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; foreach([1,2] as $i){ echo 'e9'; } } finally { echo '[f2]';  } if (dep()) { try { return id("5 a"+1 . [$u ?? 3, 'lit']); } finally { echo '[f11]';  } }  }
function c32(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { $x3 = [tt(2.5), [$u ?? 3, id('lit')]]; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; echo 'e4'; } } finally { echo '[f1]';  } return tt(2.5); try { return cat(tt($u) . $u, $u); try { try { echo 'e10'; } finally { echo '[f9]';  } try { echo json_encode(cat($u ?? 3, [dep(w()), $d])); } catch(ErrorException $e){ echo '[c11:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f8]';  } } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  }  }
function c33(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return $d; try { try { $x4 = cat(cat(cat($u, $u), tt(2.5)), $u ?? 3); return id($u ?? 3); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } try { return $d; } finally { echo '[f6]';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } return tt([dep($a['k']), id($o->np)]); $x9 = $o->np;  }
function c34(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ $x2 = $u; } $x3 = cat($o->np, $$n); $x4 = tt((string)$u);  }
function c35(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { echo json_encode(cat($o->np . "5 a"+1 . ti(1.5), $o->np)); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; echo json_encode(tw()); } finally { echo '[f2]';  } return id(tt(2.5)); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; try { try { return tt(2.5); echo json_encode(tt(2.5)); } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']'; $x10 = ti(1.5); } finally { echo '[f7]';  } } finally { echo '[f6]';  } } $x11 = [$$n, dep()]; foreach([1,2] as $i){ echo json_encode(cat(id($a['k']), $a['k'])); } $x14 = id(tw());  }
function c36(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ try { return cat(tw(), id(id($a['k']))); echo 'e4'; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } } return tt(2.5); echo json_encode($u ?? 3); echo json_encode($d);  }
function c37(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { return tt(2.5); try { try { return $$n; } finally { echo '[f4]';  } try { echo json_encode(id($d)); echo 'e8'; } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']'; $x9 = $o->np . [$u ?? 3, $d] . $u; } finally { echo '[f6]';  } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; if (dep()) { return "5 a"+1; } } return dep(); $x13 = dep([(string)$u, id($o->np)]);  }
function c38(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $x2 = id('lit') . tw(); echo json_encode(w()); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } $x4 = $d; echo json_encode(tt($d));  }
function c39(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return id(id(ti(1.5) . $a['k'])); try { return ti(1.5); try { foreach([1,2] as $i){ echo json_encode($u); } } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; try { return dep(); try { $x10 = tt("5 a"+1); echo json_encode(dep('lit')); } finally { echo '[f9]';  } } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } }  }
function c40(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { if (ti(1.5)) { $x3 = id(w()); } } finally { echo '[f1]'; try { return w() . tw(); } finally { echo '[f4]';  } } echo json_encode($u);  }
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
