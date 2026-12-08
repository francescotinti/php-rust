//! S-195 p.66 — a plain variable on the left of a binary operator is read when the operator runs (`$i + $i++` is 3);
//! what an error handler itself raises is rendered at once, with its own line, and a handler it installs is live.
//! Expected output = PHP 8.5.7 on the same script. Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

#[test]
fn a_variable_left_of_a_binary_operator_is_read_when_the_operator_runs() {
    let script = r##"function a(){ $i=1; return $i + $i++; }
function b(){ $i=1; $r = $i + $i++; return $r; }
function c(){ $i=1; $r = $i * ($i = 5); return $r; }
function d(){ $i=1; $j = 2; $r = $i - ($i += $j); return $r; }
function e(){ $i=1; return [$i == $i++, $i < ++$i, $i <=> $i--, $i | ($i = 4), $i % ($i = 3), $i ** ($i = 2), $i . ($i = 7), $i ?? ($i = 9), $i === $i++];  }
function f(){ $a=[1,2]; $i=0; return [$a[$i] + $i++, $i + $a[$i++], $a + ($a = [5=>5])]; }
function g(){ $o = new stdClass; $o->p = 1; $i = 1; return [$o->p + $o->p++, $i + ($o->p = 10) + $i++]; }
function h(){ $i = 1; $f = function() use (&$i) { return $i++; }; return [$i + $f(), $i - $f(), $i * $f()]; }
function k(){ static $s = 1; return $s + $s++; }
function m(int $i){ return $i + $i++ + $i; }
function n(){ $i = 1; $r = &$i; return $i + $i++; }
function p(){ $i = 1; return ($i) + $i++; }
function q(){ $i = 1; $x = $i + ($y = $i++) + $i; return [$x, $y]; }
function r(){ $i = 1; return -$i + $i++; }
function s(){ $i = 1; $i2 = 1; return [$i + ++$i, $i2 + $i2-- - $i2]; }
function t(){ global $gg; $gg = 1; return $gg + $gg++; }
function u(){ $i = 1; return $i xor ($i = 0); }
function v(){ $i = 5; return [$i <=> ($i = 1), $i << ($i = 2), $i & ($i = 6), $i ^ ($i = 1), $i >> ($i = 1), $i / ($i = 4), $i != ($i = 2), $i !== ($i = 2), $i >= ($i = 3), $i > ($i = 3), $i <= ($i = 1)]; }
foreach (['a','b','c','d','e','f','g','h','k','n','p','q','r','s','t','u','v'] as $fn) echo $fn, ':', json_encode($fn()), "\n";
echo json_encode(m(1)), "\n"; $z = 1; echo $z + $z++, "\n"; $z = 1; echo $z + ($z = 5), "\n";
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"a:3
b:3
c:25
d:0
e:[false,false,-1,4,0,4,"77",7,false]
f:[1,4,{"5":5}]
g:[2,12]
h:[3,1,12]
k:3
n:3
p:3
q:[5,1]
r:0
s:[4,1]
t:3
u:false
v:[0,8,6,0,0,1,false,false,true,false,true]
5
3
10"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn late_left_operand_in_conditions_and_statements() {
    let script = r##"function t($l,$f){ echo "#$l "; try { echo json_encode($f()); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(); } echo "\n"; }
set_error_handler(function($n,$s,$f,$l){ echo "[$s]"; return true; });
t(1, function(){ $i=1; if ($i < $i++) return 'lt'; return 'ge'; });
t(2, function(){ $i=1; $n=0; while ($i <= ($i += 2) && $n++ < 3) {} return [$i,$n]; });
t(3, function(){ $i=1; return $i == $i++ ? 'eq' : 'ne'; });
t(4, function(){ $i=3; for ($k=0; $k < ($i -= 1); $k++) {} return [$k,$i]; });
t(5, function(){ $a=[]; if ($u < (int)$a['k']) return 1; return 0; });
t(6, function(){ $a=[]; return $u === $a['k']; });
t(7, function(){ $i=1; $i += $i++; return $i; });
t(8, function(){ $i=1; $i = $i + $i++ + $i--; return $i; });
t(9, function(){ $i=2; return $i ** $i-- ** $i; });
t(10, function(){ $i=1; $a=[10,20,30]; return [$a[$i] + $a[$i++], $i]; });
t(11, function(){ $i=1; return [$i, $i++, $i + $i]; });
t(13, function(){ $s='a'; return $s . ($s .= 'b') . $s; });
t(14, function(){ $s='a'; return $s == ($s = 'b'); });
t(15, function(){ $x=null; return $x ?? ($x = 1) + $x; });
t(16, function(){ $o=new ArrayObject([1]); $i=0; return $i + $o[$i++ + 0] + $i; });
t(17, function(){ $i=1; $f = fn() => $i + $i++; return $f(); });
t(18, function(){ $i=1; return match(true) { $i > $i++ => 'gt', default => 'no' }; });
t(19, function(){ $i=1; switch ($i + $i++) { case 3: return 'three'; case 2: return 'two'; } return 'other'; });
t(20, function(){ $i=1; return "v" . ($i + $i++) . "/" . ($i - --$i); });
t(21, function(){ $i=1; return $i + (function() use (&$i) { $i = 10; return 1; })(); });
t(22, function(){ $i=1; $r = [$i + $i++ => $i]; return $r; });
t(23, function(){ $i = 5; return $i instanceof stdClass || $i > $i--; });
t(24, function(){ $i=1; do { $i++; } while ($i < ($i > 5 ? 0 : $i + 1) && $i < 4); return $i; });
t(25, function(){ return $und + ($und = 5); });
t(26, function(){ $i = '5'; return $i + ($i = 'x'); });
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"#1 "ge"
#2 [9,4]
#3 "ne"
#4 [1,1]
#5 [Undefined array key "k"][Undefined variable $u]0
#6 [Undefined array key "k"][Undefined variable $u]true
#7 3
#8 5
#9 1
#10 [40,2]
#11 [1,1,4]
#13 "ababab"
#14 true
#15 2
#16 3
#17 3
#18 "gt"
#19 "three"
#20 "v3\/0"
#21 11
#22 {"3":2}
#23 false
#24 4
#25 10
#26 TypeError:Unsupported operand types: string + string"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn late_left_operand_orders_the_diagnostics() {
    let script = r##"$i=1; echo $i + $i++, "\n"; $i=1; echo $i . $i++, "\n"; $a=[1]; $i=0; echo $a[$i] + ($i = 5), "\n";
function f(){ $a=[]; return $u1 + (int)$a["nk"]; } f();
function g(){ $a=[]; return $u1 . $a["nk"]; } g();
function h2(){ $a=[]; return $u1 + $u2; } h2();
function h3(){ $a=[]; return [$u1, $a['k']]; } h3();
function h4(){ $a=[]; return $u1 + $a["nk"]; } h4();
function h5(){ $a=[]; return ($u1) + (int)$a["nk"]; } h5();
function h6(){ $a=[]; return $u1 == (int)$a["nk"]; } h6();
function h7(){ $a=[]; return $u1 ?: (int)$a["nk"]; } h7();
function h8(){ $a=[]; return -$u1 + (int)$a["nk"]; } h8();
function h9(){ $a=[]; return $u1 + $u2 + (int)$a["nk"] + $u3; } h9();
function h10(){ $a=[]; return strlen($u1 . (string)$a["nk"]); } h10();
function h11(){ $a=[]; return $u1 <=> (int)$a["nk"]; } h11();
function h12(){ $a=[]; return $u1 && (int)$a["nk"]; } h12();
function h13(){ $a=[]; return $u1 ?? (int)$a["nk"]; } h13();
function h14(){ $a=[]; $x = $u1 + (int)$a["nk"]; return $u1 % ((int)$a["nk"] + 1); } h14();
set_error_handler(function($n,$s,$f,$l){ static $k=0; echo "[h$l:$s]"; if ($k++ == 0) { $z = "3 x" + 1; echo $nov; } return true; });
function k1(){ return "5 apples" + 1; } echo k1(), "\n"; echo $uu, "|", k1(), "\n";
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"3
21
6

Warning: Undefined array key "nk" in Command line code on line 2

Warning: Undefined variable $u1 in Command line code on line 2

Warning: Undefined array key "nk" in Command line code on line 3

Warning: Undefined variable $u1 in Command line code on line 3

Warning: Undefined variable $u1 in Command line code on line 4

Warning: Undefined variable $u2 in Command line code on line 4

Warning: Undefined variable $u1 in Command line code on line 5

Warning: Undefined array key "k" in Command line code on line 5

Warning: Undefined array key "nk" in Command line code on line 6

Warning: Undefined variable $u1 in Command line code on line 6

Warning: Undefined array key "nk" in Command line code on line 7

Warning: Undefined variable $u1 in Command line code on line 7

Warning: Undefined array key "nk" in Command line code on line 8

Warning: Undefined variable $u1 in Command line code on line 8

Warning: Undefined variable $u1 in Command line code on line 9

Warning: Undefined array key "nk" in Command line code on line 9

Warning: Undefined variable $u1 in Command line code on line 10

Warning: Undefined array key "nk" in Command line code on line 10

Warning: Undefined variable $u1 in Command line code on line 11

Warning: Undefined variable $u2 in Command line code on line 11

Warning: Undefined array key "nk" in Command line code on line 11

Warning: Undefined variable $u3 in Command line code on line 11

Warning: Undefined array key "nk" in Command line code on line 12

Warning: Undefined variable $u1 in Command line code on line 12

Warning: Undefined array key "nk" in Command line code on line 13

Warning: Undefined variable $u1 in Command line code on line 13

Warning: Undefined variable $u1 in Command line code on line 14

Warning: Undefined array key "nk" in Command line code on line 15

Warning: Undefined array key "nk" in Command line code on line 16

Warning: Undefined variable $u1 in Command line code on line 16

Warning: Undefined array key "nk" in Command line code on line 16

Warning: Undefined variable $u1 in Command line code on line 16
[h18:A non-numeric value encountered]
Warning: A non-numeric value encountered in Command line code on line 17

Warning: Undefined variable $nov in Command line code on line 17
6
[h18:Undefined variable $uu]|[h18:A non-numeric value encountered]6"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn what_an_error_handler_raises_is_rendered_where_it_arises() {
    let script = r##"class L { static $log=[]; static $act=[]; static $n=0; }
#[\Deprecated("dm")] function dz(){ return 1; }
function h($n,$s,$f,$l){ L::$log[]=$n.':'.substr($s,0,24); L::$n++; if(L::$n>6) { L::$log[]='STOP'; return true; }
 foreach(L::$act as $a){ switch($a){ case 'ar': $z="3 x"+1; break; case 'uv': $z=$nov; break; case 'ui': $q=[]; $z=$q['nk']; break; case 'dep': $z=dz(); break; case 'a2s': $z="".[1]; break;
  case 'th': throw new ErrorException($s,0,$n,$f,$l); case 'f': return false; case 'tr': trigger_error("T", E_USER_NOTICE); break;
  case 'set': set_error_handler(function($n,$s){ echo "[in:$s]"; return true; }); $z="2 q"+1; restore_error_handler(); break; case 'egl': L::$log[]='egl='.json_encode(error_get_last()['message']??null); break; } } return true; }
function t($l,$act,$f){ L::$log=[]; L::$n=0; L::$act=$act; echo "#$l "; try{$r=json_encode($f());}catch(\Throwable $e){$r=get_class($e).': '.substr($e->getMessage(),0,40);} L::$act=[]; echo $r,' | ',implode(';',L::$log),"\n"; }
function w(){ return "5 apples"+1; }
function e1(){ try { $x=$u; return w(); } catch(ErrorException $e){ return 'c'; } }
function c1(int $a){ try { return $a; } catch(ErrorException $e){ return 'c'; } }
#[\Deprecated("m1")] function d1($a=0){ return 'd1'; }
set_error_handler('h');
t(1, ["ar"], function(){ return "5 a"+1; });
t(2, ["uv"], function(){ return "5 a"+1; });
t(3, ["ui"], function(){ return "5 a"+1; });
t(4, ["dep"], function(){ return "5 a"+1; });
t(5, ["a2s"], function(){ return "5 a"+1; });
t(6, ["ar","uv"], function(){ return "5 a"+1; });
t(7, ["uv","ar"], function(){ return "5 a"+1; });
t(8, ["ar","f"], function(){ return "5 a"+1; });
t(9, ["uv","f"], function(){ return "5 a"+1; });
t(10, ["ar","th"], function(){ return "5 a"+1; });
t(11, ["uv","th"], function(){ return "5 a"+1; });
t(12, ["set"], function(){ return "5 a"+1; });
t(13, ["ar","ar"], function(){ return "5 a"+1; });
t(14, ["tr"], function(){ return "5 a"+1; });
t(15, ["egl"], function(){ return "5 a"+1; });
t(16, ["ui","dep","th"], function(){ return "5 a"+1; });
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"#1 
Warning: A non-numeric value encountered in Command line code on line 4
6 | 2:A non-numeric value enco
#2 
Warning: Undefined variable $nov in Command line code on line 4
6 | 2:A non-numeric value enco
#3 
Warning: Undefined array key "nk" in Command line code on line 4
6 | 2:A non-numeric value enco
#4 
Deprecated: Function dz() is deprecated, dm in Command line code on line 4
6 | 2:A non-numeric value enco
#5 
Warning: Array to string conversion in Command line code on line 4
6 | 2:A non-numeric value enco
#6 
Warning: A non-numeric value encountered in Command line code on line 4

Warning: Undefined variable $nov in Command line code on line 4
6 | 2:A non-numeric value enco
#7 
Warning: Undefined variable $nov in Command line code on line 4

Warning: A non-numeric value encountered in Command line code on line 4
6 | 2:A non-numeric value enco
#8 
Warning: A non-numeric value encountered in Command line code on line 4

Warning: A non-numeric value encountered in Command line code on line 20
6 | 2:A non-numeric value enco
#9 
Warning: Undefined variable $nov in Command line code on line 4

Warning: A non-numeric value encountered in Command line code on line 21
6 | 2:A non-numeric value enco
#10 
Warning: A non-numeric value encountered in Command line code on line 4
ErrorException: A non-numeric value encountered | 2:A non-numeric value enco
#11 
Warning: Undefined variable $nov in Command line code on line 4
ErrorException: A non-numeric value encountered | 2:A non-numeric value enco
#12 [in:A non-numeric value encountered]6 | 2:A non-numeric value enco
#13 
Warning: A non-numeric value encountered in Command line code on line 4

Warning: A non-numeric value encountered in Command line code on line 4
6 | 2:A non-numeric value enco
#14 
Notice: T in Command line code on line 5
6 | 2:A non-numeric value enco
#15 6 | 2:A non-numeric value enco;egl="T"
#16 
Warning: Undefined array key "nk" in Command line code on line 4

Deprecated: Function dz() is deprecated, dm in Command line code on line 4
ErrorException: A non-numeric value encountered | 2:A non-numeric value enco"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}
