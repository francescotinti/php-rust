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
function c1(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ echo 'e2'; } echo json_encode($a['k']); return dep();  }
function c2(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = $a['k']; try { echo json_encode(dep(tt(ti(1.5))) . cat((string)$u, [w(), 'lit'])); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f2]';  } try { try { foreach([1,2] as $i){ echo json_encode(tw()); } echo json_encode($u); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f5]';  } echo 'e9'; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]';  } $x10 = $d;  }
function c3(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = id('lit'); echo json_encode($u ?? 3);  }
function c4(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; echo json_encode([$u ?? 3, tt(2.5)]); try { echo json_encode(tt(tw())); try { try { echo 'e7'; } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']'; echo json_encode(dep()); } } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; $x9 = (string)$u . $$n; }  }
function c5(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return id(id(w())); foreach([1,2] as $i){ echo json_encode(id(ti(1.5)) . w()); } $x4 = $$n . ti(1.5); try { try { try { echo json_encode('lit'); return tt(2.5); } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f6]'; return $u; } return $o->np; } finally { echo '[f5]';  }  }
function c6(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ $x2 = (string)$u; } $x3 = "5 a"+1; try { echo 'e5'; } finally { echo '[f4]';  }  }
function c7(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode($$n); foreach([1,2] as $i){ return "5 a"+1; }  }
function c8(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = w(); return $u; echo json_encode(cat(id('lit'), ti(1.5))); echo 'e4';  }
function c9(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ return $u; } return w();  }
function c10(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if ($d) { try { return tt(2.5); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; return $d; } } return dep($$n . tw()) . dep(tt(2.5) . $a['k']); echo json_encode(dep()); echo json_encode(ti(1.5));  }
function c11(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode(tt(cat(id($u ?? 3), tt($a['k'])))); if (id(tt(2.5))) { try { try { $x5 = $d; $x6 = dep(cat($a['k'], [tt(2.5), ti(1.5)])); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; $x7 = [id($d), ti(1.5)] . w(); } finally { echo '[f4]';  } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f3]';  } }  }
function c12(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if (w()) { try { return (string)$u; } finally { echo '[f2]';  } } return $$n . ti(1.5); foreach([1,2] as $i){ echo 'e6'; } echo json_encode(id($a['k']));  }
function c13(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ try { try { $x4 = 'lit'; } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']';  } echo json_encode(cat($$n, $o->np)); } finally { echo '[f2]';  } } try { echo 'e7'; echo 'e8'; } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } $x9 = cat(id($u), dep($$n));  }
function c14(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode($u); foreach([1,2] as $i){ echo json_encode(tt(2.5) . w()); }  }
function c15(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if ($o->np) { $x2 = cat(id(tw()), 'lit'); } try { $x4 = [dep(tw()), tt(2.5)]; echo json_encode(dep()); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; $x6 = cat(dep(), [tw(), tt($$n)]); } echo json_encode(tt(2.5));  }
function c16(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo json_encode(cat('lit', $u)); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } return cat(tt($u), $u); echo json_encode(cat(id($d), (string)$u)); return id($u);  }
function c17(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; echo json_encode($$n); return 'lit'; try { return dep(); } finally { echo '[f4]';  }  }
function c18(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; echo 'e2'; echo json_encode('lit'); echo json_encode('lit');  }
function c19(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return ti(1.5); try { return $$n; try { try { echo 'e6'; } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f5]';  } return 'lit'; } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']'; echo 'e8'; } finally { echo '[f4]';  } } finally { echo '[f2]';  } $x9 = $u;  }
function c20(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo json_encode(tt(w())); echo json_encode(dep($a['k'])); } finally { echo '[f1]';  } echo json_encode($o->np); try { try { echo json_encode($$n); } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']'; echo 'e8'; } } finally { echo '[f5]';  } $x9 = ti(1.5);  }
function c21(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { foreach([1,2] as $i){ echo json_encode(tt($u ?? 3)); } if ([ti(1.5), $u ?? 3] . id($a['k'])) { try { $x6 = ["5 a"+1, $o->np] . tt(2.5); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } $x7 = $$n;  }
function c22(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ echo 'e2'; } echo json_encode(cat(tw(), id($a['k']))); return tt(id($u ?? 3));  }
function c23(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if (dep()) { try { return "5 a"+1; } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } } try { echo json_encode((string)$u); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  }  }
function c24(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if (cat([$u ?? 3, "5 a"+1], w())) { try { try { $x4 = $o->np; $x5 = id(dep()); } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; echo json_encode("5 a"+1 . $u); } finally { echo '[f3]';  } try { echo json_encode([$u ?? 3, cat($$n, $o->np)]); } finally { echo '[f7]';  } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']'; try { echo json_encode((string)$u); return tt(2.5); } catch(ErrorException $e){ echo '[c9:', substr($e->getMessage(),0,14), ']';  } } finally { echo '[f2]';  } } try { if ($u ?? 3) { echo json_encode($u); } if ($o->np) { echo json_encode(id(id(tt((string)$u)))); } } catch(ErrorException $e){ echo '[c12:', substr($e->getMessage(),0,14), ']';  } try { $x18 = ti(1.5); echo json_encode([$u, id($u) . $u]); } catch(ErrorException $e){ echo '[c17:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f17]';  }  }
function c25(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ if (tt('lit')) { return 'lit'; } } try { return $a['k'] . dep($$n); echo json_encode("5 a"+1); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f4]';  } echo json_encode('lit' . cat($u ?? 3, 'lit') . [$u ?? 3, dep()]); return $d . id($u);  }
function c26(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return $$n; echo 'e2';  }
function c27(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { if ('lit') { echo json_encode(dep(id($u))); } try { echo 'e5'; try { $x7 = $o->np; } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']'; echo json_encode((string)$u); } } finally { echo '[f4]';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } echo 'e9';  }
function c28(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { echo json_encode($$n . ti(1.5)); } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']'; $x3 = tt(ti(1.5)); } finally { echo '[f1]';  } echo json_encode($a['k']); echo json_encode($u); try { foreach([1,2] as $i){ if ($$n . (string)$u) { $x9 = tt(2.5); } } return $a['k'] . $a['k']; } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  }  }
function c29(){ $d=1; $a=[]; $o=new stdClass; $n='u'; if ("5 a"+1) { echo json_encode($o->np); } foreach([1,2] as $i){ return dep($a['k'] . $a['k'] . tw()); } $x5 = id($u ?? 3); foreach([1,2] as $i){ try { foreach([1,2] as $i){ echo json_encode(tt(dep(cat($$n, $a['k'])))); } } catch(ErrorException $e){ echo '[c7:', substr($e->getMessage(),0,14), ']'; echo json_encode(dep(id('lit'))); } }  }
function c30(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode((string)$u); foreach([1,2] as $i){ return cat(id([dep(), $u]), ['lit', $a['k']] . (string)$u); } foreach([1,2] as $i){ foreach([1,2] as $i){ try { echo 'e7'; echo json_encode(tw()); } catch(ErrorException $e){ echo '[c6:', substr($e->getMessage(),0,14), ']';  } } } return $a['k'];  }
function c31(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo json_encode($d); echo 'e2'; return dep();  }
function c32(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return [$a['k'], (string)$u]; echo 'e2';  }
function c33(){ $d=1; $a=[]; $o=new stdClass; $n='u'; $x1 = tt([$u, id(dep())]); echo 'e2'; echo json_encode(w());  }
function c34(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { return id($u); } finally { echo '[f1]'; $x3 = dep(ti(1.5)); } echo 'e4'; $x5 = [w(), $a['k']]; return tt(id(['lit', $u]));  }
function c35(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return $a['k']; echo json_encode(dep(ti(1.5)) . dep($a['k'])); if ($a['k']) { echo 'e4'; } foreach([1,2] as $i){ echo 'e6'; }  }
function c36(){ $d=1; $a=[]; $o=new stdClass; $n='u'; echo 'e1'; return [$$n, 'lit']; return ti(1.5); foreach([1,2] as $i){ try { $x6 = dep(dep($o->np)) . id($o->np); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']'; return dep(id($d)) . id(w()); } }  }
function c37(){ $d=1; $a=[]; $o=new stdClass; $n='u'; foreach([1,2] as $i){ return (string)$u; } try { try { echo json_encode(id((string)$u)); return tw(); } catch(ErrorException $e){ echo '[c4:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c3:', substr($e->getMessage(),0,14), ']'; echo 'e7'; } try { echo 'e9'; } catch(ErrorException $e){ echo '[c8:', substr($e->getMessage(),0,14), ']';  }  }
function c38(){ $d=1; $a=[]; $o=new stdClass; $n='u'; return cat("5 a"+1, $o->np); try { foreach([1,2] as $i){ echo 'e4'; } echo json_encode((string)$u); } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } $x6 = $d;  }
function c39(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { try { return "5 a"+1; foreach([1,2] as $i){ $x5 = $a['k']; } } catch(ErrorException $e){ echo '[c2:', substr($e->getMessage(),0,14), ']';  } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f1]';  } echo json_encode(w());  }
function c40(){ $d=1; $a=[]; $o=new stdClass; $n='u'; try { $x2 = tt(2.5); if (tt(id($o->np))) { return [id(tt(w())), $o->np]; } } catch(ErrorException $e){ echo '[c1:', substr($e->getMessage(),0,14), ']';  } try { echo json_encode($u); } catch(ErrorException $e){ echo '[c5:', substr($e->getMessage(),0,14), ']';  } finally { echo '[f5]';  } return $a['k'];  }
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
