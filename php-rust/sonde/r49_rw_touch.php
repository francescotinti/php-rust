<?php
class L { static $log=[]; }
function h($n,$s,$f,$l){ echo "[$s@$l]"; $GLOBALS["touched"]=1; return true; }
function t($l,$f){ echo "#$l "; try{$r=json_encode($f());}catch(\Throwable $e){$r=get_class($e).': '.$e->getMessage().' @'.$e->getLine();} echo $r,"\n"; }
set_error_handler('h');
function f0(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $u++; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f1(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = ++$u; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f2(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $u--; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f3(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = --$u; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f4(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $u += 2; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f5(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $u -= 2; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f6(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $u *= 2; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f7(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $u /= 2; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f8(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $u .= "x"; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f9(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $u %= 2; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f10(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $u **= 2; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f11(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $u |= 1; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f12(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $u &= 1; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f13(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $u ^= 1; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f14(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $u <<= 1; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f15(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $u >>= 1; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f16(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $u ??= 5; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f17(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $u["k"]++; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f18(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = ++$u["k"]; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f19(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $u["k"]--; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f20(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $u["k"] += 2; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f21(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $u["k"] .= "x"; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f22(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $u["k"] ??= 5; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f23(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $u["a"]["b"]++; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f24(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $u["a"]["b"] .= "x"; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f25(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $u["a"]["b"] += 1; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f26(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $u[0][1][2]++; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f27(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $u[] = 1; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f28(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $u["k"][] = 1; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f29(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $u["k"] = 1; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f30(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $a["k"]++; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f31(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $a["k"] += 2; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f32(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $a["k"] .= "x"; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f33(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $a["x"]["y"]++; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f34(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $a["x"]["y"] .= "z"; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f35(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $a[5]++; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f36(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $a[1.5]++; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f37(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $a[true]++; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f38(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $a[null]++; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f39(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $a["have"]++; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f40(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $a["have"] .= "x"; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f41(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $a["nest"]["no"]++; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f42(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $a["nest"]["yes"]++; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f43(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $a["str"]["k"]++; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f44(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $a["int"]["k"]++; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f45(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $a["nul"]["k"]++; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f46(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $a["fal"]["k"]++; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f47(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $n++; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f48(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $n .= "x"; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f49(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $n["k"]++; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f50(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $n["k"] .= "x"; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f51(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $s .= $u; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f52(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $s .= $u["k"]; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f53(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $i += $u; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f54(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $i += $a["no"]; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f55(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $u->p++; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f56(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $u->p .= "x"; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f57(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $o->p++; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f58(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $o->p .= "x"; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f59(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $o->p["k"]++; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f60(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $o->arr["no"]++; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f61(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $o->arr["no"] .= "x"; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f62(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $o->arr["have"]++; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f63(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $r++; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
function f64(){ $a=['have'=>1,'nest'=>['yes'=>1],'str'=>'s','int'=>5,'nul'=>null,'fal'=>false]; $n=null; $s='s'; $i=1; $o=new stdClass; $o->arr=['have'=>1]; $name='dyn'; $q=1; $r=&$rr; $v = $r["k"]++; return [$v, get_defined_vars()['u'] ?? 'UNSET', $a['k'] ?? ($a['x'] ?? 'NA'), $n, $s, $i]; }
t(0, 'f0');
t(1, 'f1');
t(2, 'f2');
t(3, 'f3');
t(4, 'f4');
t(5, 'f5');
t(6, 'f6');
t(7, 'f7');
t(8, 'f8');
t(9, 'f9');
t(10, 'f10');
t(11, 'f11');
t(12, 'f12');
t(13, 'f13');
t(14, 'f14');
t(15, 'f15');
t(16, 'f16');
t(17, 'f17');
t(18, 'f18');
t(19, 'f19');
t(20, 'f20');
t(21, 'f21');
t(22, 'f22');
t(23, 'f23');
t(24, 'f24');
t(25, 'f25');
t(26, 'f26');
t(27, 'f27');
t(28, 'f28');
t(29, 'f29');
t(30, 'f30');
t(31, 'f31');
t(32, 'f32');
t(33, 'f33');
t(34, 'f34');
t(35, 'f35');
t(36, 'f36');
t(37, 'f37');
t(38, 'f38');
t(39, 'f39');
t(40, 'f40');
t(41, 'f41');
t(42, 'f42');
t(43, 'f43');
t(44, 'f44');
t(45, 'f45');
t(46, 'f46');
t(47, 'f47');
t(48, 'f48');
t(49, 'f49');
t(50, 'f50');
t(51, 'f51');
t(52, 'f52');
t(53, 'f53');
t(54, 'f54');
t(55, 'f55');
t(56, 'f56');
t(57, 'f57');
t(58, 'f58');
t(59, 'f59');
t(60, 'f60');
t(61, 'f61');
t(62, 'f62');
t(63, 'f63');
t(64, 'f64');
// main scope and globals
t('m0', function(){ global $g0; return $g0++; });
t('m1', function(){ global $g1; return ++$g1; });
t('m2', function(){ global $g2; return $g2--; });
t('m3', function(){ global $g3; return --$g3; });
t('m4', function(){ global $g4; return $g4 += 2; });
t('m5', function(){ global $g5; return $g5 -= 2; });
t('m6', function(){ global $g6; return $g6 *= 2; });
t('m7', function(){ global $g7; return $g7 /= 2; });
t('m8', function(){ global $g8; return $g8 .= "x"; });
t('m9', function(){ global $g9; return $g9 %= 2; });
t('m10', function(){ global $g10; return $g10 **= 2; });
t('m11', function(){ global $g11; return $g11 |= 1; });
t('m12', function(){ global $g12; return $g12 &= 1; });
t('m13', function(){ global $g13; return $g13 ^= 1; });
t('m14', function(){ global $g14; return $g14 <<= 1; });
t('m15', function(){ global $g15; return $g15 >>= 1; });
t('m16', function(){ global $g16; return $g16 ??= 5; });
t('m17', function(){ global $g17; return $g17["k"]++; });
t('m18', function(){ global $g18; return ++$g18["k"]; });
t('m19', function(){ global $g19; return $g19["k"]--; });
t('m20', function(){ global $g20; return $g20["k"] += 2; });
t('m21', function(){ global $g21; return $g21["k"] .= "x"; });
t('m22', function(){ global $g22; return $g22["k"] ??= 5; });
t('m23', function(){ global $g23; return $g23["a"]["b"]++; });
t('m24', function(){ global $g24; return $g24["a"]["b"] .= "x"; });
t('m25', function(){ global $g25; return $g25["a"]["b"] += 1; });
t('m26', function(){ global $g26; return $g26[0][1][2]++; });
t('m27', function(){ global $g27; return $g27[] = 1; });
t('m28', function(){ global $g28; return $g28["k"][] = 1; });
t('m29', function(){ global $g29; return $g29["k"] = 1; });
echo "#M0 "; try { $res = $mu++; echo json_encode($res); } catch (Throwable $e) { echo get_class($e),': ',$e->getMessage(); } echo "\n";
echo "#M1 "; try { $res = $mu2 .= "x"; echo json_encode($res); } catch (Throwable $e) { echo get_class($e),': ',$e->getMessage(); } echo "\n";
echo "#M2 "; try { $res = $mu3 += 1; echo json_encode($res); } catch (Throwable $e) { echo get_class($e),': ',$e->getMessage(); } echo "\n";
echo "#M3 "; try { $res = $mu4["k"]++; echo json_encode($res); } catch (Throwable $e) { echo get_class($e),': ',$e->getMessage(); } echo "\n";
echo "#M4 "; try { $res = $mu5["k"] .= "x"; echo json_encode($res); } catch (Throwable $e) { echo get_class($e),': ',$e->getMessage(); } echo "\n";
echo "#M5 "; try { $res = $mu6["a"]["b"]++; echo json_encode($res); } catch (Throwable $e) { echo get_class($e),': ',$e->getMessage(); } echo "\n";
echo "#M6 "; try { $res = ++$mu7; echo json_encode($res); } catch (Throwable $e) { echo get_class($e),': ',$e->getMessage(); } echo "\n";
echo "#M7 "; try { $res = $mu8--; echo json_encode($res); } catch (Throwable $e) { echo get_class($e),': ',$e->getMessage(); } echo "\n";
echo "#M8 "; try { $res = $_GET["zz"]++; echo json_encode($res); } catch (Throwable $e) { echo get_class($e),': ',$e->getMessage(); } echo "\n";
echo "#M9 "; try { $res = $_GET["zz2"] .= "x"; echo json_encode($res); } catch (Throwable $e) { echo get_class($e),': ',$e->getMessage(); } echo "\n";
echo "#M10 "; try { $res = $GLOBALS["gg"]++; echo json_encode($res); } catch (Throwable $e) { echo get_class($e),': ',$e->getMessage(); } echo "\n";
echo "#M11 "; try { $res = $GLOBALS["gg2"] .= "x"; echo json_encode($res); } catch (Throwable $e) { echo get_class($e),': ',$e->getMessage(); } echo "\n";
echo "#M12 "; try { $res = $_SERVER["nokey"]["x"]++; echo json_encode($res); } catch (Throwable $e) { echo get_class($e),': ',$e->getMessage(); } echo "\n";
function st(){ static $s1, $s2 = [], $s3 = 5; return [$s1++, $s2['k']++, $s3 .= 'x', $s1, $s2]; }
t('st', 'st'); t('st2', 'st');
t('cl', function(){ $c = function() use (&$zz){ return $zz++; }; return [$c(), $c()]; });
t('cl2', function(){ $c = function(){ return $zz .= 'a'; }; return [$c(), $c()]; });
t('loop', function(){ foreach([1,2] as $x){ $sum += $x; $cat .= $x; $cnt++; $arr[$x]++; } return [$sum, $cat, $cnt, $arr]; });
t('un', function(){ $x = 5; unset($x); $x++; return $x; });
t('un2', function(){ $x = [1]; unset($x[0]); $x[0]++; return $x; });
t('for', function(){ for (; $i < 2; $i++) { $t .= $i; } return [$i, $t]; });
t('wh', function(){ while ($k++ < 2) { $z -= 1; } return [$k, $z]; });
t('tern', function(){ return ($u += 1) ? $u : 0; });
t('arg', function(){ return strlen($u .= 'abc'); });
t('nested', function(){ return [$u++ + $v++, $w .= $x .= 'q']; });
t('ret', function(){ try { return $u++; } finally { $z .= 'f'; } });
echo "done\n";
