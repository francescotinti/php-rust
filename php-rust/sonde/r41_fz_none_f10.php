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
function c1(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return id($d); echo json_encode([[[tt(2.5), (string)$u], dep()], $$n]); echo json_encode(tt($o->np)); $x4 = dep();  }
function c2(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = dep() . tt("5 a"+1); echo 'e2';  }
function c3(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode(cat("5 a"+1, tt(tt($a['k'])))); return w(); echo json_encode(id(id("5 a"+1)));  }
function c4(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if ('lit') { $x2 = tt(2.5); } return $o->np; echo json_encode(cat(dep(tw()) . $u ?? 3, cat($$n, "5 a"+1)));  }
function c5(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode([$u, $$n]); echo json_encode(tt($u . $$n . (string)$u));  }
function c6(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ echo json_encode(w()); } foreach([1,2] as $i){ return [w(), w() . cat(w(), tw())]; } if ($u ?? 3) { echo json_encode([$u, tw()]); }  }
function c7(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode([ti(1.5), (string)$u]); return 'lit'; try { echo json_encode(id($d)); } finally { echo '[f3]';  } try { foreach([1,2] as $i){ try { echo 'e8'; } finally { echo '[f7]';  } } $x9 = id($o->np); } finally { echo '[f5]';  }  }
function c8(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return ti(1.5); try { try { $x4 = $u ?? 3; } finally { echo '[f3]';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; $x5 = dep([id((string)$u), id($o->np)]); } finally { echo '[f2]';  }  }
function c9(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { return $u; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; echo json_encode((string)$u); } try { if ($o->np) { $x7 = tw(); } $x8 = cat($$n, $u) . ti(1.5) . tw() . $$n; } finally { echo '[f5]';  } } finally { echo '[f1]';  } try { foreach([1,2] as $i){ return $$n; } } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f9]'; foreach([1,2] as $i){ try { return ti(1.5); echo json_encode(dep()); } catch(ErrorException $e){ echo '[c13:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f13]';  } } } if ('lit') { foreach([1,2] as $i){ echo json_encode($u . cat("5 a"+1, dep()) . cat($a['k'], tw() . $u)); } } if (w()) { echo json_encode($a['k']); }  }
function c10(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if ($a['k'] . cat($u, (string)$u)) { $x2 = $o->np; } return cat(w(), $o->np);  }
function c11(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { return w(); echo 'e3'; } finally { echo '[f1]';  } foreach([1,2] as $i){ echo json_encode(cat($u ?? 3, id(['lit', $u ?? 3]))); } echo json_encode(dep($u)); if ($u ?? 3) { return [tt($d . $d), 'lit']; }  }
function c12(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode(id($o->np)); echo json_encode('lit' . id($d));  }
function c13(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode(id(tt(tw()))); echo 'e2';  }
function c14(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode([cat(tt(2.5), $$n), tw()]); echo json_encode($d);  }
function c15(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; return tt(2.5);  }
function c16(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return $d; echo 'e2'; $x3 = "5 a"+1; foreach([1,2] as $i){ $x5 = $$n; }  }
function c17(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ return id('lit'); } try { $x4 = $u; echo json_encode(tt(2.5)); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } echo json_encode((string)$u); echo 'e7';  }
function c18(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = id(id($u ?? 3)); echo json_encode([[w(), $$n], cat(id((string)$u), dep())]);  }
function c19(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { foreach([1,2] as $i){ if ($u ?? 3) { echo 'e4'; } } try { $x6 = "5 a"+1; return id(tt(w())); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']'; return tt('lit'); } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } $x9 = ti(1.5);  }
function c20(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { $x3 = $a['k']; echo json_encode('lit'); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } try { $x6 = $$n; } finally { echo '[f5]';  } } finally { echo '[f1]';  } $x7 = dep(); $x8 = cat($a['k'], ti(1.5));  }
function c21(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = [[tt((string)$u), $u], tt(tt(2.5))]; if ($u) { echo json_encode('lit'); } try { echo json_encode(id(cat([tw(), "5 a"+1], id($u)))); } finally { echo '[f4]';  }  }
function c22(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo 'e2'; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } $x3 = cat($o->np, dep()); $x4 = dep();  }
function c23(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = cat(cat(id($o->np), 'lit' . $a['k']), [$$n, $$n]); $x2 = [$a['k'], id(dep(tt(2.5)))];  }
function c24(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return $u; echo 'e2'; return tt(2.5); try { echo json_encode([tt($u ?? 3), 'lit']); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; echo 'e6'; } finally { echo '[f4]';  }  }
function c25(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { return [tt($u), id($d)]; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } $x3 = cat(id(tt($d)), id($o->np)); try { echo json_encode(id('lit' . $a['k']) . id((string)$u)); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]';  } try { try { return dep($u ?? 3); echo json_encode($u ?? 3); } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']'; echo json_encode('lit'); } foreach([1,2] as $i){ return tt(cat(id('lit'), [tw(), 'lit'])); } } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  }  }
function c26(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { try { echo json_encode(dep($u ?? 3)); $x5 = ti(1.5); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } try { $x7 = w(); } finally { echo '[f6]';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; try { $x9 = id($u); $x10 = id(cat($u ?? 3, dep())); } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f1]'; $x11 = id('lit'); } foreach([1,2] as $i){ echo 'e13'; } try { foreach([1,2] as $i){ foreach([1,2] as $i){ echo 'e17'; } } } catch(ErrorException $e){ echo '[c14:', substr($e->getMessage(),0,14), ']'; try { echo 'e19'; return [$$n, tt(2.5)]; } catch(ErrorException $e){ echo '[c18:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f14]';  }  }
function c27(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo json_encode(ti(1.5)); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; echo 'e3'; } finally { echo '[f1]';  } echo json_encode(w()); foreach([1,2] as $i){ try { $x7 = tt(ti(1.5) . ti(1.5) . tt(2.5)); try { echo json_encode($o->np); echo json_encode(dep()); } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f8]';  } } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f6]';  } } $x11 = dep(id("5 a"+1));  }
function c28(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return id(dep()); return $u; return $u;  }
function c29(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; echo json_encode(dep(dep()));  }
function c30(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = $d; echo json_encode(id(tt(2.5)));  }
function c31(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = $$n; return (string)$u; echo json_encode(tw());  }
function c32(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if ($u . $$n) { echo 'e2'; } if ([w(), $a['k']] . id((string)$u)) { echo json_encode([$o->np, $u]); }  }
function c33(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = (string)$u; $x2 = $u ?? 3; echo json_encode(w()); return cat($$n, id(tt(2.5)));  }
function c34(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo json_encode($u); try { echo json_encode(id($$n)); echo 'e5'; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } if ('lit') { foreach([1,2] as $i){ echo json_encode(id(id(tt($u)))); } } $x9 = $o->np;  }
function c35(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ echo 'e2'; } $x3 = tt(dep(w())); echo json_encode(cat((string)$u, dep($d)));  }
function c36(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo 'e2'; if ($$n) { try { echo json_encode([[id(w()), $o->np . tw()], dep() . ti(1.5)]); $x6 = cat($u ?? 3, id(ti(1.5)) . id($a['k'])); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]';  } } } finally { echo '[f1]';  } echo 'e7'; return tw(); try { echo 'e10'; } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f9]'; return tt(2.5); }  }
function c37(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { return $a['k']; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } try { echo json_encode($d); try { try { return $a['k']; echo json_encode($u); } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f3]';  } return tw() . $u ?? 3; return $o->np . dep();  }
function c38(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; echo json_encode($$n); return $u;  }
function c39(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo json_encode(dep()); echo 'e3'; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } $x4 = dep(ti(1.5) . dep($u ?? 3));  }
function c40(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return tt((string)$u); echo json_encode([w(), tt($u ?? 3)] . (string)$u); try { try { try { echo json_encode($$n); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; echo 'e7'; } finally { echo '[f4]';  } echo json_encode(dep($u)); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } echo json_encode($a['k']);  }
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
