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
function c1(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $x2 = "5 a"+1 . $u; } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } try { return id(cat(cat($o->np, $u), $o->np)); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; try { try { $x7 = dep($u); } finally { echo '[f6]';  } } finally { echo '[f5]'; echo json_encode($$n); } }  }
function c2(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return id($u . dep(tw())); $x2 = dep($d); echo 'e3';  }
function c3(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; echo json_encode(dep());  }
function c4(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo json_encode(id(tw()) . id('lit') . $$n . $$n); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; if (tw()) { return id([tt('lit'), id($u ?? 3)]); } } echo json_encode(dep());  }
function c5(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return tw(); echo json_encode(w());  }
function c6(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return $$n; try { try { echo json_encode(cat("5 a"+1 . tt(2.5), tt(tt(2.5))) . tt(2.5)); } finally { echo '[f3]';  } echo json_encode($u); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } if ([id((string)$u), tt(2.5)]) { try { return 'lit'; } finally { echo '[f7]';  } }  }
function c7(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ $x2 = $o->np . dep(); } echo json_encode(id((string)$u . $$n)); echo json_encode($a['k']);  }
function c8(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo json_encode(tw()); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } foreach([1,2] as $i){ return [(string)$u, dep([$u, (string)$u])]; }  }
function c9(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ return $u; } return tt('lit'); $x4 = tt(ti(1.5)) . dep(tt(2.5)); if ($a['k']) { if ([$a['k'], $d] . id($u ?? 3)) { return 'lit'; } }  }
function c10(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = [$u, $$n]; echo 'e2'; echo json_encode(tt($d));  }
function c11(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = dep($u); echo json_encode(dep(cat(id((string)$u), id('lit'))));  }
function c12(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; echo json_encode(tw());  }
function c13(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $x2 = ti(1.5); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } echo 'e3';  }
function c14(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode(cat(tt(2.5) . $d . $a['k'], dep(ti(1.5)))); if (id(dep(w()))) { echo 'e3'; }  }
function c15(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = $d; return [$$n, dep()];  }
function c16(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $x2 = cat(tw(), (string)$u) . $$n; try { try { echo json_encode($a['k']); return (string)$u; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; $x7 = ti(1.5); } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } return w(); return "5 a"+1; if (dep(tt($u))) { try { return $o->np; } catch(ErrorException $e){ echo '[c11:', substr($e->getMessage(),0,14), ']';  } }  }
function c17(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = id(dep($d)); echo json_encode([$a['k'], cat(ti(1.5), [$d, tw()])]);  }
function c18(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { $x3 = (string)$u; try { $x5 = $d; $x6 = "5 a"+1; } finally { echo '[f4]';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } $x7 = tt((string)$u); } finally { echo '[f1]';  } echo json_encode(tw() . w()); foreach([1,2] as $i){ try { return dep(cat("5 a"+1, cat((string)$u, 'lit'))); echo 'e12'; } finally { echo '[f10]';  } } $x13 = $u;  }
function c19(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = 'lit'; $x2 = 'lit'; $x3 = $u ?? 3;  }
function c20(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo json_encode($u); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; try { try { echo json_encode($u . (string)$u); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]';  } } finally { echo '[f3]'; try { return dep([$a['k'], dep($u)]); } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } } } try { echo 'e9'; } finally { echo '[f8]';  } try { try { try { $x13 = $u; $x14 = tt((string)$u) . "5 a"+1 . id($a['k']); } catch(ErrorException $e){ echo '[c12:', substr($e->getMessage(),0,14), ']';  } echo json_encode($a['k']); } finally { echo '[f11]';  } } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']'; echo json_encode(ti(1.5)); }  }
function c21(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode(dep([[tw(), ti(1.5)], "5 a"+1 . w()])); foreach([1,2] as $i){ echo 'e3'; } $x4 = dep(); if (dep([(string)$u, $o->np])) { return $$n; }  }
function c22(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode(tw() . tw()); return (string)$u;  }
function c23(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return "5 a"+1; return "5 a"+1; echo json_encode(dep(id("5 a"+1)));  }
function c24(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { foreach([1,2] as $i){ try { $x4 = ti(1.5); $x5 = ti(1.5); } finally { echo '[f3]';  } } foreach([1,2] as $i){ try { echo json_encode($$n); $x9 = $u ?? 3; } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } return cat($u, id((string)$u)); $x11 = $d; try { echo json_encode(tt(2.5)); } catch(ErrorException $e){ echo '[c12:', substr($e->getMessage(),0,14), ']';  }  }
function c25(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode(tt(tt(cat($a['k'], tt(2.5))))); $x2 = id($d) . cat($$n, tw()); try { if ('lit') { if (id($d)) { $x6 = [id($d), dep(tt(2.5)) . id((string)$u)]; } } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; if (w()) { return tt(tt(2.5)); } } finally { echo '[f3]';  }  }
function c26(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = cat(dep(id(w())), [w(), dep()]); echo 'e2'; if (ti(1.5)) { echo json_encode((string)$u); }  }
function c27(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { echo 'e3'; foreach([1,2] as $i){ echo json_encode(tw()); } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } try { try { echo json_encode($u ?? 3); } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f7]';  } } finally { echo '[f6]';  } } finally { echo '[f1]';  } if ($u) { try { echo 'e11'; try { echo 'e13'; echo json_encode(id(id((string)$u))); } catch(ErrorException $e){ echo '[c12:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']';  } } if (tw()) { try { try { echo json_encode([cat((string)$u, w()), cat((string)$u, ti(1.5))]); return cat($u, $o->np); } catch(ErrorException $e){ echo '[c17:', substr($e->getMessage(),0,14), ']'; $x20 = (string)$u; } } catch(ErrorException $e){ echo '[c16:', substr($e->getMessage(),0,14), ']'; $x21 = dep(cat(tw(), $u . $u ?? 3)); } }  }
function c28(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return tw(); $x2 = $$n . id($a['k']);  }
function c29(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return tt($u); echo 'e2'; $x3 = [$a['k'], tt(2.5)];  }
function c30(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode(id($u)); echo json_encode(id(id(dep($$n)))); try { echo json_encode(tt($u ?? 3)); if (["5 a"+1, tt(2.5)]) { try { $x7 = id($d); echo 'e8'; } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']'; $x9 = $u; } finally { echo '[f6]';  } } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; try { $x11 = cat(dep([w(), tt(2.5)]), $o->np); } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']';  } } $x12 = dep(cat([tt(2.5), $a['k']], ['lit', dep()]));  }
function c31(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = tt($a['k']); echo 'e2'; try { return tt(cat($$n, w())); try { echo 'e6'; return id([ti(1.5), dep()]); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f5]';  } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; if (dep(dep(w()))) { echo 'e9'; } } $x10 = (string)$u;  }
function c32(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode((string)$u); echo json_encode($o->np);  }
function c33(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode("5 a"+1); echo json_encode([id(dep() . $a['k']), tw()]);  }
function c34(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return cat(id(cat((string)$u, w())), $$n); try { try { return $u; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; echo json_encode(cat(w(), id((string)$u)) . [[$a['k'], $u], dep() . $$n]); } finally { echo '[f3]';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  }  }
function c35(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if ($u) { echo 'e2'; } echo 'e3';  }
function c36(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ return cat($o->np, ti(1.5)); } try { echo 'e4'; try { echo json_encode(id($u ?? 3)); } finally { echo '[f5]'; try { echo json_encode([(string)$u, $u]); $x9 = $a['k']; } finally { echo '[f7]';  } } } finally { echo '[f3]';  } try { $x11 = (string)$u; foreach([1,2] as $i){ try { $x14 = tw(); } catch(ErrorException $e){ echo '[c13:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f13]';  } } } catch(ErrorException $e){ echo '[c10:', substr($e->getMessage(),0,14), ']';  }  }
function c37(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if ([$o->np, tt(ti(1.5))]) { echo 'e2'; } echo 'e3';  }
function c38(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = tw(); if ($d) { $x3 = $a['k']; } try { echo json_encode(dep(dep($u . 'lit'))); echo json_encode($u ?? 3); } finally { echo '[f4]';  } return [$u ?? 3, w()];  }
function c39(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { echo 'e3'; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } return [cat(id($$n), [$a['k'], $u]), id("5 a"+1 . tt(2.5))]; if (tw()) { echo 'e6'; }  }
function c40(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode(id(id(dep(tw())))); return tt(2.5); echo json_encode(id(id(id(w())))); try { try { try { echo json_encode(cat('lit', tt($d))); $x8 = id($$n); } finally { echo '[f6]';  } } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; echo 'e9'; } finally { echo '[f4]';  }  }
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
