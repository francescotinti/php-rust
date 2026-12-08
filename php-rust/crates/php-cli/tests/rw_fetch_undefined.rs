//! S-195 — the read half of a read-modify-write reports what is missing (the variable, the global, every key and
//! property on the way) BEFORE the write, as Zend's RW fetch does. Expected output = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

#[test]
fn a_read_modify_write_of_an_undefined_variable_or_key_warns_before_the_write() {
    let script = r##"class L { static $log=[]; }
function h($n,$s,$f,$l){ echo "[$s@$l]"; return true; }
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
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"#0 [Undefined variable $u@5][null,1,"NA",null,"s",1]
#1 [Undefined variable $u@6][1,1,"NA",null,"s",1]
#2 [Undefined variable $u@7][Decrement on type null has no effect, this will change in the next major version of PHP@7][null,"UNSET","NA",null,"s",1]
#3 [Undefined variable $u@8][Decrement on type null has no effect, this will change in the next major version of PHP@8][null,"UNSET","NA",null,"s",1]
#4 [Undefined variable $u@9][2,2,"NA",null,"s",1]
#5 [Undefined variable $u@10][-2,-2,"NA",null,"s",1]
#6 [Undefined variable $u@11][0,0,"NA",null,"s",1]
#7 [Undefined variable $u@12][0,0,"NA",null,"s",1]
#8 [Undefined variable $u@13]["x","x","NA",null,"s",1]
#9 [Undefined variable $u@14][0,0,"NA",null,"s",1]
#10 [Undefined variable $u@15][0,0,"NA",null,"s",1]
#11 [Undefined variable $u@16][1,1,"NA",null,"s",1]
#12 [Undefined variable $u@17][0,0,"NA",null,"s",1]
#13 [Undefined variable $u@18][1,1,"NA",null,"s",1]
#14 [Undefined variable $u@19][0,0,"NA",null,"s",1]
#15 [Undefined variable $u@20][0,0,"NA",null,"s",1]
#16 [5,5,"NA",null,"s",1]
#17 [Undefined variable $u@22][Undefined array key "k"@22][null,{"k":1},"NA",null,"s",1]
#18 [Undefined variable $u@23][Undefined array key "k"@23][1,{"k":1},"NA",null,"s",1]
#19 [Undefined variable $u@24][Undefined array key "k"@24][Decrement on type null has no effect, this will change in the next major version of PHP@24][null,{"k":null},"NA",null,"s",1]
#20 [Undefined variable $u@25][Undefined array key "k"@25][2,{"k":2},"NA",null,"s",1]
#21 [Undefined variable $u@26][Undefined array key "k"@26]["x",{"k":"x"},"NA",null,"s",1]
#22 [5,{"k":5},"NA",null,"s",1]
#23 [Undefined variable $u@28][Undefined array key "a"@28][Undefined array key "b"@28][null,{"a":{"b":1}},"NA",null,"s",1]
#24 [Undefined variable $u@29][Undefined array key "a"@29][Undefined array key "b"@29]["x",{"a":{"b":"x"}},"NA",null,"s",1]
#25 [Undefined variable $u@30][Undefined array key "a"@30][Undefined array key "b"@30][1,{"a":{"b":1}},"NA",null,"s",1]
#26 [Undefined variable $u@31][Undefined array key 0@31][Undefined array key 1@31][Undefined array key 2@31][null,[{"1":{"2":1}}],"NA",null,"s",1]
#27 [1,[1],"NA",null,"s",1]
#28 [1,{"k":[1]},"NA",null,"s",1]
#29 [1,{"k":1},"NA",null,"s",1]
#30 [Undefined array key "k"@35][null,"UNSET",1,null,"s",1]
#31 [Undefined array key "k"@36][2,"UNSET",2,null,"s",1]
#32 [Undefined array key "k"@37]["x","UNSET","x",null,"s",1]
#33 [Undefined array key "x"@38][Undefined array key "y"@38][null,"UNSET",{"y":1},null,"s",1]
#34 [Undefined array key "x"@39][Undefined array key "y"@39]["z","UNSET",{"y":"z"},null,"s",1]
#35 [Undefined array key 5@40][null,"UNSET","NA",null,"s",1]
#36 [Implicit conversion from float 1.5 to int loses precision@41][Undefined array key 1@41][null,"UNSET","NA",null,"s",1]
#37 [Undefined array key 1@42][null,"UNSET","NA",null,"s",1]
#38 [Using null as an array offset is deprecated, use an empty string instead@43][Undefined array key ""@43][null,"UNSET","NA",null,"s",1]
#39 [1,"UNSET","NA",null,"s",1]
#40 ["1x","UNSET","NA",null,"s",1]
#41 [Undefined array key "no"@46][null,"UNSET","NA",null,"s",1]
#42 [1,"UNSET","NA",null,"s",1]
#43 TypeError: Cannot access offset of type string on string @48
#44 Error: Cannot use a scalar value as an array @49
#45 [Undefined array key "k"@50][null,"UNSET","NA",null,"s",1]
#46 [Automatic conversion of false to array is deprecated@51][Undefined array key "k"@51][null,"UNSET","NA",null,"s",1]
#47 [null,"UNSET","NA",1,"s",1]
#48 ["x","UNSET","NA","x","s",1]
#49 [Undefined array key "k"@54][null,"UNSET","NA",{"k":1},"s",1]
#50 [Undefined array key "k"@55]["x","UNSET","NA",{"k":"x"},"s",1]
#51 [Undefined variable $u@56]["s","UNSET","NA",null,"s",1]
#52 [Undefined variable $u@57][Trying to access array offset on null@57]["s","UNSET","NA",null,"s",1]
#53 [Undefined variable $u@58][1,"UNSET","NA",null,"s",1]
#54 [Undefined array key "no"@59][1,"UNSET","NA",null,"s",1]
#55 [Undefined variable $u@60]Error: Attempt to increment/decrement property "p" on null @60
#56 [Undefined variable $u@61]Error: Attempt to assign property "p" on null @61
#57 [Undefined property: stdClass::$p@62][null,"UNSET","NA",null,"s",1]
#58 [Undefined property: stdClass::$p@63]["x","UNSET","NA",null,"s",1]
#59 [Undefined property: stdClass::$p@64][Undefined array key "k"@64][null,"UNSET","NA",null,"s",1]
#60 [Undefined array key "no"@65][null,"UNSET","NA",null,"s",1]
#61 [Undefined array key "no"@66]["x","UNSET","NA",null,"s",1]
#62 [1,"UNSET","NA",null,"s",1]
#63 [null,"UNSET","NA",null,"s",1]
#64 [Undefined array key "k"@69][null,"UNSET","NA",null,"s",1]
#m0 null
#m1 1
#m2 [Decrement on type null has no effect, this will change in the next major version of PHP@138]null
#m3 [Decrement on type null has no effect, this will change in the next major version of PHP@139]null
#m4 2
#m5 -2
#m6 0
#m7 0
#m8 "x"
#m9 0
#m10 0
#m11 1
#m12 0
#m13 1
#m14 0
#m15 0
#m16 5
#m17 [Undefined array key "k"@153]null
#m18 [Undefined array key "k"@154]1
#m19 [Undefined array key "k"@155][Decrement on type null has no effect, this will change in the next major version of PHP@155]null
#m20 [Undefined array key "k"@156]2
#m21 [Undefined array key "k"@157]"x"
#m22 5
#m23 [Undefined array key "a"@159][Undefined array key "b"@159]null
#m24 [Undefined array key "a"@160][Undefined array key "b"@160]"x"
#m25 [Undefined array key "a"@161][Undefined array key "b"@161]1
#m26 [Undefined array key 0@162][Undefined array key 1@162][Undefined array key 2@162]null
#m27 1
#m28 1
#m29 1
#M0 [Undefined variable $mu@166]null
#M1 [Undefined variable $mu2@167]"x"
#M2 [Undefined variable $mu3@168]1
#M3 [Undefined variable $mu4@169][Undefined array key "k"@169]null
#M4 [Undefined variable $mu5@170][Undefined array key "k"@170]"x"
#M5 [Undefined variable $mu6@171][Undefined array key "a"@171][Undefined array key "b"@171]null
#M6 [Undefined variable $mu7@172]1
#M7 [Undefined variable $mu8@173][Decrement on type null has no effect, this will change in the next major version of PHP@173]null
#M8 [Undefined array key "zz"@174]null
#M9 [Undefined array key "zz2"@175]"x"
#M10 [Undefined global variable $gg@176]null
#M11 [Undefined global variable $gg2@177]"x"
#M12 [Undefined array key "nokey"@178][Undefined array key "x"@178]null
#st [Undefined array key "k"@179][null,null,"5x",1,{"k":1}]
#st2 [1,1,"5xx",2,{"k":2}]
#cl [null,1]
#cl2 [Undefined variable $zz@182][Undefined variable $zz@182]["a","a"]
#loop [Undefined variable $sum@183][Undefined variable $cat@183][Undefined variable $cnt@183][Undefined variable $arr@183][Undefined array key 1@183][Undefined array key 2@183][3,"12",2,{"1":1,"2":1}]
#un [Undefined variable $x@184]1
#un2 [Undefined array key 0@185][1]
#for [Undefined variable $i@186][Undefined variable $i@186][Undefined variable $t@186][Undefined variable $i@186][2,"1"]
#wh [Undefined variable $k@187][Undefined variable $z@187][3,-2]
#tern [Undefined variable $u@188]1
#arg [Undefined variable $u@189]3
#nested [Undefined variable $u@190][Undefined variable $v@190][Undefined variable $x@190][Undefined variable $w@190][0,"q"]
#ret [Undefined variable $u@191][Undefined variable $z@191]null
done"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn a_handler_that_touches_state_during_the_rw_warning_is_overwritten_by_the_write() {
    let script = r##"class L { static $log=[]; }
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
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"#0 [Undefined variable $u@5][null,1,"NA",null,"s",1]
#1 [Undefined variable $u@6][1,1,"NA",null,"s",1]
#2 [Undefined variable $u@7][Decrement on type null has no effect, this will change in the next major version of PHP@7][null,"UNSET","NA",null,"s",1]
#3 [Undefined variable $u@8][Decrement on type null has no effect, this will change in the next major version of PHP@8][null,"UNSET","NA",null,"s",1]
#4 [Undefined variable $u@9][2,2,"NA",null,"s",1]
#5 [Undefined variable $u@10][-2,-2,"NA",null,"s",1]
#6 [Undefined variable $u@11][0,0,"NA",null,"s",1]
#7 [Undefined variable $u@12][0,0,"NA",null,"s",1]
#8 [Undefined variable $u@13]["x","x","NA",null,"s",1]
#9 [Undefined variable $u@14][0,0,"NA",null,"s",1]
#10 [Undefined variable $u@15][0,0,"NA",null,"s",1]
#11 [Undefined variable $u@16][1,1,"NA",null,"s",1]
#12 [Undefined variable $u@17][0,0,"NA",null,"s",1]
#13 [Undefined variable $u@18][1,1,"NA",null,"s",1]
#14 [Undefined variable $u@19][0,0,"NA",null,"s",1]
#15 [Undefined variable $u@20][0,0,"NA",null,"s",1]
#16 [5,5,"NA",null,"s",1]
#17 [Undefined variable $u@22][Undefined array key "k"@22][null,{"k":1},"NA",null,"s",1]
#18 [Undefined variable $u@23][Undefined array key "k"@23][1,{"k":1},"NA",null,"s",1]
#19 [Undefined variable $u@24][Undefined array key "k"@24][Decrement on type null has no effect, this will change in the next major version of PHP@24][null,{"k":null},"NA",null,"s",1]
#20 [Undefined variable $u@25][Undefined array key "k"@25][2,{"k":2},"NA",null,"s",1]
#21 [Undefined variable $u@26][Undefined array key "k"@26]["x",{"k":"x"},"NA",null,"s",1]
#22 [5,{"k":5},"NA",null,"s",1]
#23 [Undefined variable $u@28][Undefined array key "a"@28][Undefined array key "b"@28][null,{"a":{"b":1}},"NA",null,"s",1]
#24 [Undefined variable $u@29][Undefined array key "a"@29][Undefined array key "b"@29]["x",{"a":{"b":"x"}},"NA",null,"s",1]
#25 [Undefined variable $u@30][Undefined array key "a"@30][Undefined array key "b"@30][1,{"a":{"b":1}},"NA",null,"s",1]
#26 [Undefined variable $u@31][Undefined array key 0@31][Undefined array key 1@31][Undefined array key 2@31][null,[{"1":{"2":1}}],"NA",null,"s",1]
#27 [1,[1],"NA",null,"s",1]
#28 [1,{"k":[1]},"NA",null,"s",1]
#29 [1,{"k":1},"NA",null,"s",1]
#30 [Undefined array key "k"@35][null,"UNSET",1,null,"s",1]
#31 [Undefined array key "k"@36][2,"UNSET",2,null,"s",1]
#32 [Undefined array key "k"@37]["x","UNSET","x",null,"s",1]
#33 [Undefined array key "x"@38][Undefined array key "y"@38][null,"UNSET",{"y":1},null,"s",1]
#34 [Undefined array key "x"@39][Undefined array key "y"@39]["z","UNSET",{"y":"z"},null,"s",1]
#35 [Undefined array key 5@40][null,"UNSET","NA",null,"s",1]
#36 [Implicit conversion from float 1.5 to int loses precision@41][Undefined array key 1@41][null,"UNSET","NA",null,"s",1]
#37 [Undefined array key 1@42][null,"UNSET","NA",null,"s",1]
#38 [Using null as an array offset is deprecated, use an empty string instead@43][Undefined array key ""@43][null,"UNSET","NA",null,"s",1]
#39 [1,"UNSET","NA",null,"s",1]
#40 ["1x","UNSET","NA",null,"s",1]
#41 [Undefined array key "no"@46][null,"UNSET","NA",null,"s",1]
#42 [1,"UNSET","NA",null,"s",1]
#43 TypeError: Cannot access offset of type string on string @48
#44 Error: Cannot use a scalar value as an array @49
#45 [Undefined array key "k"@50][null,"UNSET","NA",null,"s",1]
#46 [Automatic conversion of false to array is deprecated@51][Undefined array key "k"@51][null,"UNSET","NA",null,"s",1]
#47 [null,"UNSET","NA",1,"s",1]
#48 ["x","UNSET","NA","x","s",1]
#49 [Undefined array key "k"@54][null,"UNSET","NA",{"k":1},"s",1]
#50 [Undefined array key "k"@55]["x","UNSET","NA",{"k":"x"},"s",1]
#51 [Undefined variable $u@56]["s","UNSET","NA",null,"s",1]
#52 [Undefined variable $u@57][Trying to access array offset on null@57]["s","UNSET","NA",null,"s",1]
#53 [Undefined variable $u@58][1,"UNSET","NA",null,"s",1]
#54 [Undefined array key "no"@59][1,"UNSET","NA",null,"s",1]
#55 [Undefined variable $u@60]Error: Attempt to increment/decrement property "p" on null @60
#56 [Undefined variable $u@61]Error: Attempt to assign property "p" on null @61
#57 [Undefined property: stdClass::$p@62][null,"UNSET","NA",null,"s",1]
#58 [Undefined property: stdClass::$p@63]["x","UNSET","NA",null,"s",1]
#59 [Undefined property: stdClass::$p@64][Undefined array key "k"@64][null,"UNSET","NA",null,"s",1]
#60 [Undefined array key "no"@65][null,"UNSET","NA",null,"s",1]
#61 [Undefined array key "no"@66]["x","UNSET","NA",null,"s",1]
#62 [1,"UNSET","NA",null,"s",1]
#63 [null,"UNSET","NA",null,"s",1]
#64 [Undefined array key "k"@69][null,"UNSET","NA",null,"s",1]
#m0 null
#m1 1
#m2 [Decrement on type null has no effect, this will change in the next major version of PHP@138]null
#m3 [Decrement on type null has no effect, this will change in the next major version of PHP@139]null
#m4 2
#m5 -2
#m6 0
#m7 0
#m8 "x"
#m9 0
#m10 0
#m11 1
#m12 0
#m13 1
#m14 0
#m15 0
#m16 5
#m17 [Undefined array key "k"@153]null
#m18 [Undefined array key "k"@154]1
#m19 [Undefined array key "k"@155][Decrement on type null has no effect, this will change in the next major version of PHP@155]null
#m20 [Undefined array key "k"@156]2
#m21 [Undefined array key "k"@157]"x"
#m22 5
#m23 [Undefined array key "a"@159][Undefined array key "b"@159]null
#m24 [Undefined array key "a"@160][Undefined array key "b"@160]"x"
#m25 [Undefined array key "a"@161][Undefined array key "b"@161]1
#m26 [Undefined array key 0@162][Undefined array key 1@162][Undefined array key 2@162]null
#m27 1
#m28 1
#m29 1
#M0 [Undefined variable $mu@166]null
#M1 [Undefined variable $mu2@167]"x"
#M2 [Undefined variable $mu3@168]1
#M3 [Undefined variable $mu4@169][Undefined array key "k"@169]null
#M4 [Undefined variable $mu5@170][Undefined array key "k"@170]"x"
#M5 [Undefined variable $mu6@171][Undefined array key "a"@171][Undefined array key "b"@171]null
#M6 [Undefined variable $mu7@172]1
#M7 [Undefined variable $mu8@173][Decrement on type null has no effect, this will change in the next major version of PHP@173]null
#M8 [Undefined array key "zz"@174]null
#M9 [Undefined array key "zz2"@175]"x"
#M10 [Undefined global variable $gg@176]null
#M11 [Undefined global variable $gg2@177]"x"
#M12 [Undefined array key "nokey"@178][Undefined array key "x"@178]null
#st [Undefined array key "k"@179][null,null,"5x",1,{"k":1}]
#st2 [1,1,"5xx",2,{"k":2}]
#cl [null,1]
#cl2 [Undefined variable $zz@182][Undefined variable $zz@182]["a","a"]
#loop [Undefined variable $sum@183][Undefined variable $cat@183][Undefined variable $cnt@183][Undefined variable $arr@183][Undefined array key 1@183][Undefined array key 2@183][3,"12",2,{"1":1,"2":1}]
#un [Undefined variable $x@184]1
#un2 [Undefined array key 0@185][1]
#for [Undefined variable $i@186][Undefined variable $i@186][Undefined variable $t@186][Undefined variable $i@186][2,"1"]
#wh [Undefined variable $k@187][Undefined variable $z@187][3,-2]
#tern [Undefined variable $u@188]1
#arg [Undefined variable $u@189]3
#nested [Undefined variable $u@190][Undefined variable $v@190][Undefined variable $x@190][Undefined variable $w@190][0,"q"]
#ret [Undefined variable $u@191][Undefined variable $z@191]null
done"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn rw_chains_through_properties_report_every_missing_step_and_throw_with_the_verb_of_the_op() {
    let script = r##"set_error_handler(function($n,$s,$f,$l){ echo "[$s@$l]"; return true; });
function t($l,$f){ echo "#$l "; try{$r=json_encode($f());}catch(\Throwable $e){$r=get_class($e).': '.$e->getMessage();} echo $r,"\n"; }
t(1, fn() => $GLOBALS['nope']);
t(2, fn() => $GLOBALS['nope2']['k']);
t(3, fn() => $GLOBALS['g3']++);
t(4, fn() => $GLOBALS['g4'] .= 'x');
t(5, fn() => $GLOBALS['g5'] += 1);
t(6, fn() => $GLOBALS['g6']['k']++);
t(7, fn() => $GLOBALS['g7']['k'] .= 'x');
t(8, fn() => --$GLOBALS['g8']);
t(9, fn() => $GLOBALS['g9'] ??= 3);
t(10, fn() => isset($GLOBALS['g10']));
t(11, function(){ $n = null; return $n->p++; });
t(12, function(){ $n = null; return $n->p .= 'x'; });
t(13, function(){ $n = null; return $n->p += 1; });
t(14, function(){ return $u->p += 1; });
t(15, function(){ return ++$u->p; });
t(16, function(){ $n = 5; return $n->p++; });
t(17, function(){ $n = 's'; return $n->p .= 'x'; });
t(18, function(){ $o = new stdClass; return $o->p++; });
t(19, function(){ $o = new stdClass; return $o->p .= 'x'; });
t(20, function(){ $o = new stdClass; return $o->p['k']++; });
t(21, function(){ $o = new stdClass; return $o->p['k'] .= 'x'; });
t(22, function(){ $o = new stdClass; $o->a = ['h'=>1]; return [$o->a['no']++, $o->a['no2'] .= 'x', $o->a['no3'] += 2, $o->a['h']++, $o->a['x']['y']++]; });
t(23, function(){ $o = new stdClass; $o->q = new stdClass; return [$o->q->r++, $o->q->s .= 'x', $o->q->t['k']++]; });
t(24, function(){ return $u->a['k']++; });
t(25, function(){ return $u->a->b++; });
t(26, function(){ $n = null; return $n->a['k'] .= 'x'; });
t(27, function(){ $a = []; return $a['o']->p++; });
t(28, function(){ $a = ['o' => new stdClass]; return [$a['o']->p++, $a['o']->q['k']++, $a['z']['o']++]; });
class S { static $a = []; static $n; public $arr = []; public ?array $t = null; function m(){ return [$this->arr['k']++, $this->t['k']++, $this->arr['a']['b'] .= 'x']; } }
t(29, fn() => [S::$a['k']++, S::$a['j'] .= 'x', S::$n['z']++, S::$n['w']['v'] += 1]);
t(30, fn() => (new S)->m());
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"#1 [Undefined global variable $nope@3]null
#2 [Undefined global variable $nope2@4][Trying to access array offset on null@4]null
#3 [Undefined global variable $g3@5]null
#4 [Undefined global variable $g4@6]"x"
#5 [Undefined global variable $g5@7]1
#6 [Undefined global variable $g6@8][Undefined array key "k"@8]null
#7 [Undefined global variable $g7@9][Undefined array key "k"@9]"x"
#8 [Undefined global variable $g8@10][Decrement on type null has no effect, this will change in the next major version of PHP@10]null
#9 3
#10 false
#11 Error: Attempt to increment/decrement property "p" on null
#12 Error: Attempt to assign property "p" on null
#13 Error: Attempt to assign property "p" on null
#14 [Undefined variable $u@16]Error: Attempt to assign property "p" on null
#15 [Undefined variable $u@17]Error: Attempt to increment/decrement property "p" on null
#16 Error: Attempt to increment/decrement property "p" on int
#17 Error: Attempt to assign property "p" on string
#18 [Undefined property: stdClass::$p@20]null
#19 [Undefined property: stdClass::$p@21]"x"
#20 [Undefined property: stdClass::$p@22][Undefined array key "k"@22]null
#21 [Undefined property: stdClass::$p@23][Undefined array key "k"@23]"x"
#22 [Undefined array key "no"@24][Undefined array key "no2"@24][Undefined array key "no3"@24][Undefined array key "x"@24][Undefined array key "y"@24][null,"x",2,1,null]
#23 [Undefined property: stdClass::$r@25][Undefined property: stdClass::$s@25][Undefined property: stdClass::$t@25][Undefined array key "k"@25][null,"x",null]
#24 [Undefined variable $u@26]Error: Attempt to modify property "a" on null
#25 [Undefined variable $u@27]Error: Attempt to modify property "a" on null
#26 Error: Attempt to modify property "a" on null
#27 [Undefined array key "o"@29]Error: Attempt to increment/decrement property "p" on null
#28 [Undefined property: stdClass::$p@30][Undefined property: stdClass::$q@30][Undefined array key "k"@30][Undefined array key "z"@30][Undefined array key "o"@30][null,null,null]
#29 [Undefined array key "k"@32][Undefined array key "j"@32][Undefined array key "z"@32][Undefined array key "w"@32][Undefined array key "v"@32][null,"x",null,1]
#30 [Undefined array key "k"@31][Undefined array key "k"@31][Undefined array key "a"@31][Undefined array key "b"@31][null,null,"x"]"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn a_global_read_through_the_globals_array_warns_unless_the_read_is_the_isset_kind() {
    let script = r##"set_error_handler(function($n,$s,$f,$l){ echo "[$s@$l]"; return true; });
function t($l,$f){ echo "#$l "; try{$r=json_encode($f());}catch(\Throwable $e){$r=get_class($e).': '.$e->getMessage();} echo $r,"\n"; }
$gnull = null; $gset = 7; $gz = 0;
t(1, fn() => [$GLOBALS['g9'] ??= 3, $GLOBALS['g9'] ??= 4, $GLOBALS['g9']]);
t(2, fn() => [$GLOBALS['gnull'] ??= 'n', $GLOBALS['gset'] ??= 'no', $GLOBALS['gz'] ??= 'no']);
t(3, fn() => [$GLOBALS['q1'] ?? 'd', isset($GLOBALS['q2']), empty($GLOBALS['q3']), $GLOBALS['q4']['k'] ?? 'd', isset($GLOBALS['q5']['k']), array_key_exists('q6', $GLOBALS)]);
t(4, function(){ unset($GLOBALS['q7']); return 1; });
t(5, fn() => [@$GLOBALS['q8'], $GLOBALS['q9'] = 5, $GLOBALS['q9']]);
t(6, function(){ $GLOBALS['q10']['a']['b'] = 1; $GLOBALS['q11'][] = 2; return [$GLOBALS['q10'], $GLOBALS['q11']]; });
t(7, function(){ $r = &$GLOBALS['q12']; $r = 4; return $GLOBALS['q12']; });
t(8, function(){ foreach ($GLOBALS['q13'] ?? [] as $v) {} return count($GLOBALS['q14'] ?? []); });
t(9, function(){ return [$GLOBALS['q15']?->x, is_null($GLOBALS['q16']), (string)$GLOBALS['q17'], $GLOBALS['q18'] . 'x']; });
t(10, function(){ $GLOBALS['q19']->p = 1; });
t(11, function(){ return $GLOBALS['q20']->p ?? 'd'; });
t(12, function(){ return [$GLOBALS['q21']->p++]; });
t(13, function(){ global $gg1; return [$gg1++, $gg1 .= 'x', $gg2]; });
echo $GLOBALS['m1'], $GLOBALS['m2'] ?? 'd', isset($GLOBALS['m3']) ? 1 : 0, "\n";
$GLOBALS['m4']++; $GLOBALS['m5'] .= 'x'; $GLOBALS['m6']['k'] += 1; var_dump($m4, $m5, $m6);
function ff() { return $GLOBALS['undefinedInFn']; } var_dump(ff());
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"#1 [3,3,3]
#2 ["n",7,0]
#3 ["d",false,true,"d",false,false]
#4 1
#5 [Undefined global variable $q8@8][null,5,5]
#6 [{"a":{"b":1}},[2]]
#7 4
#8 0
#9 [Undefined global variable $q15@12][Undefined global variable $q16@12][Undefined global variable $q17@12][Undefined global variable $q18@12][null,true,"","x"]
#10 Error: Attempt to assign property "p" on null
#11 "d"
#12 [Undefined global variable $q21@15]Error: Attempt to increment/decrement property "p" on null
#13 [Undefined variable $gg2@16][null,"1x",null]
[Undefined global variable $m1@17]d0
[Undefined global variable $m4@18][Undefined global variable $m5@18][Undefined global variable $m6@18][Undefined array key "k"@18]int(1)
string(1) "x"
array(1) {
  ["k"]=>
  int(1)
}
[Undefined global variable $undefinedInFn@19]NULL"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}
