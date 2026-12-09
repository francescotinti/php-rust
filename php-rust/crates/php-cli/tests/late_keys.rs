//! S-195 p.68 — a plain variable used as index (or dynamic property name) of a write target, or as key of an array
//! literal, is read when the write runs: after the right side. Expected output = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

#[test]
fn assignment_targets_read_their_variable_keys_after_the_right_side() {
    let script = r##"set_error_handler(function($n,$s,$f,$l){ echo "[$s]"; return true; });
function t($l,$f){ echo "#$l "; try { echo json_encode($f()); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(); } echo "\n"; }
t(1, function(){ $a=[]; $i=0; $a[$i] = $i++; return $a; });
t(2, function(){ $a=[]; $i=0; $a[$i][$i] = ++$i; return $a; });
t(3, function(){ $a=[]; $i=0; $j=5; $a[$i][$j] = ($i = 2) + ($j = 3); return $a; });
t(4, function(){ $a=[1,2,3]; $i=0; $a[$i] += $i++; return [$a,$i]; });
t(5, function(){ $a=[1,2,3]; $i=0; $a[$i] .= ++$i; return $a; });
t(6, function(){ $o=new stdClass; $p='x'; $o->$p = ($p = 'y'); return $o; });
t(7, function(){ $o=new stdClass; $o->a=[]; $i=0; $o->a[$i] = ++$i; return $o; });
t(8, function(){ $a=[]; $i=0; $a[$i + 0] = $i++; return $a; });
t(9, function(){ $a=[]; $k='x'; $a[$k] = ($k = 'y'); return $a; });
t(10, function(){ $a=[]; $i=0; $a[$i] = $a[$i] ?? $i++; return $a; });
t(11, function(){ $a=[]; $i=0; [$a[$i], $a[$i]] = [$i++, $i++]; return $a; });
t(12, function(){ $a=[[]]; $i=0; $a[$i][] = $i++; return $a; });
t(14, function(){ $a=[]; $i=0; $b = &$a[$i]; $a[$i] = ($i = 3); return $a; });
t(15, function(){ $a=['x'=>1]; $k='x'; unset($a[$k], $k); return $a; });
t(17, function(){ $a=[0,0,0]; $i=0; $a[$i]++; $a[$i] = $a[$i++] + 5; return $a; });
t(18, function(){ $s='abc'; $i=0; $s[$i] = chr(65 + ++$i); return $s; });
t(19, function(){ $a = new ArrayObject(); $i=0; $a[$i] = ++$i; return $a->getArrayCopy(); });
t(20, function(){ $a=[]; $i=0; $a[$i]['k'] = $i++; $a[$i]['k'] = $i; return $a; });
t(21, function(){ $i=0; $a = [$i => $i++, $i => $i++]; return $a; });
t(22, function(){ static $s = []; $i = 0; $s[$i] = ++$i; return $s; });
t(23, function(){ $a=[]; $i=0; $a[$i] = [$i++ => $i]; return $a; });
t(25, function(){ $a=[1]; $b=$a; $i=0; $a[$i] = ($a = [9,9]) ? 7 : 0; return [$a,$b]; });
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"#1 {"1":0}
#2 {"1":{"1":1}}
#3 {"2":{"3":5}}
#4 [[1,2,3],1]
#5 [1,"21",3]
#6 {"y":"y"}
#7 {"a":{"1":1}}
#8 [0]
#9 {"y":"y"}
#10 {"1":0}
#11 {"2":1}
#12 [[],[0]]
#14 {"0":null,"3":3}
#15 []
#17 [1,6,0]
#18 "aBc"
#19 {"1":1}
#20 {"1":{"k":1}}
#21 {"1":0,"2":1}
#22 {"1":1}
#23 {"1":[1]}
#25 [[7,9],[1]]"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn late_keys_keep_every_other_order() {
    let script = r##"set_error_handler(function($n,$s,$f,$l){ echo "[$s@$l]"; return true; });
function t($l,$f){ echo "#$l "; try { echo json_encode($f()); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(); } echo "\n"; }
function say($x){ echo "<$x>"; return $x; }
class D { public $n; function __construct($n){ $this->n=$n; } function __destruct(){ echo "~{$this->n}"; } }
class S { public static $s = []; public $a = []; function m(){ $i=0; $this->a[$i] = ++$i; $this->a[$i]['k'] = $i++; return $this->a; } }
t(1, function(){ $a=[]; $i=0; $a[$i][say(7)] = $i++; return $a; });
t(2, function(){ $a=[]; $i=0; $a[say(7)][$i] = ++$i; return $a; });
t(3, function(){ $a=[]; $i=0; $a[say(1)][$i][say(2)] = say(3) + $i++; return $a; });
t(4, function(){ $i=0; S::$s[$i] = ++$i; return S::$s; });
t(5, function(){ return (new S)->m(); });
t(6, function(){ $a=[]; $i=0; $a[$i] = new D(1); $a[$i] = new D(2); echo "|"; $a[$i] = null; echo "|"; return count($a); });
t(7, function(){ $a=[]; $i=0; try { $a[$i] = (function() use (&$i){ $i=5; throw new Exception('x'); })(); } catch (Exception $e) { echo "caught"; } return [$a,$i]; });
t(8, function(){ $g = (function(){ $a=[]; $i=0; $a[$i] = yield ++$i; $a[$i] .= yield 'b'; return $a; })(); $g->current(); $g->send('x'); $g->send('y'); return $g->getReturn(); });
t(9, function(){ $a=[]; $i=0; $x = ($a[$i] = $i++) + ($a[$i] = $i++); return [$a,$x]; });
t(11, function(){ $a=[]; $k='a'; $a[$k] = $a[$k = 'b'] ?? 'z'; return $a; });
t(12, function(){ $a=[1,2,3]; $i=0; $a[$i] -= $i = 2; return $a; });
t(13, function(){ $a=[[1,2],[3,4]]; $i=0; $j=0; $a[$i][$j] *= ($i = 1) + ($j = 1); return $a; });
t(14, function(){ $o = new stdClass; $o->list = []; $k = 'list'; $i = 0; $o->$k[$i] = ++$i; return $o; });
t(15, function(){ $o = new ArrayObject([]); $i = 'a'; $o[$i] = ($i = 'b'); return $o->getArrayCopy(); });
t(16, function(){ $a=[]; $i=0; $f = fn() => $a[$i] = $i++; return [$f(), $a]; });
t(17, function(){ global $ga, $gi; $ga=[]; $gi=0; $ga[$gi] = ++$gi; return $ga; });
t(18, function(){ $a=[]; $i=0; $r=&$i; $a[$i] = ++$r; return $a; });
t(19, function(){ $a=[]; $i=0; $a[$i] = [$i => $i++, $i => say($i)]; return $a; });
t(20, function(){ $a=[]; $i=0; while ($i < 3) $a[$i] = $i++ * 2; return $a; });
t(21, function(){ $a=[]; $i=0; $b = [$i => $x = ++$i]; $c = [$i => &$b]; return [$b, array_keys($c)]; });
t(22, function(){ $a=[5]; $i=0; $a[$i] = $a; $a[$i][$i] = ++$i; return $a; });
t(23, function(){ $a=[]; $i=0; return [$a[$i] = ++$i, $a]; });
t(24, function(){ $a=[]; $i=0; $a[$i] = match(true) { default => $i += 4 }; return $a; });
t(25, function(){ $a=[]; $i="k"; $a["$i"] = ($i = 'z'); $a[$i . ''] = ($i = 'q'); return $a; });
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"#1 <7>{"1":{"7":0}}
#2 <7>{"7":{"1":1}}
#3 <1><2><3>{"1":{"1":{"2":3}}}
#4 {"1":1}
#5 {"1":1,"2":{"k":1}}
#6 ~1|~2|1
#7 caught[[],5]
#8 {"1":"xy"}
#9 [{"1":0,"2":1},1]
#11 {"b":"z"}
#12 [1,2,1]
#13 [[1,2],[3,8]]
#14 {"list":{"1":1}}
#15 {"b":"b"}
#16 [0,[]]
#17 {"1":1}
#18 {"1":1}
#19 <1>{"1":{"1":1}}
#20 {"1":0,"2":2,"3":4}
#21 [{"1":1},[1]]
#22 [[5],{"1":1}]
#23 [1,{"1":1}]
#24 {"4":4}
#25 {"k":"z","z":"q"}"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}
