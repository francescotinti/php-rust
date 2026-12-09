//! S-195 p.69 — "Using null as an array offset is deprecated" (PHP 8.5) in every offset context of an array: read,
//! write, `isset`, `empty`, `??`, reference, literal key; `array_key_exists(null, …)` has its own message; what a
//! call into internal PHP code left pending is delivered at the `return` that made it. Expected output = PHP 8.5.7
//! on the same script. Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

#[test]
fn null_as_an_array_offset_is_deprecated() {
    let script = r##"set_error_handler(function($n,$s,$f,$l){ echo "[$s@$l]"; return true; });
function t($l,$f){ echo "#$l "; try { echo json_encode($f()); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(); } echo "\n"; }
t(1, function(){ $a=[]; $a[null] = 1; return $a; });
t(2, function(){ $a=[''=>3]; return $a[null]; });
t(3, function(){ $a=[''=>3]; $n=null; return isset($a[$n]); });
t(4, function(){ $a=[''=>3]; $n=null; $a[$n] += 2; return $a; });
t(5, function(){ $a=[''=>3]; $n=null; unset($a[$n]); return $a; });
t(6, function(){ $a=[''=>3]; $n=null; $a[$n]++; return $a; });
t(7, function(){ $n=null; return [$n => 1]; });
t(8, function(){ $a=[''=>3]; $n=null; return $a[$n] ?? 'd'; });
t(9, function(){ $a=[''=>[1]]; $n=null; $a[$n][] = 2; return $a; });
t(10, function(){ $a=[''=>3]; $n=null; return empty($a[$n]); });
t(11, function(){ $a=[''=>3]; $n=null; $r = &$a[$n]; $r = 9; return $a; });
t(12, function(){ $a=[''=>3]; $n=null; return array_key_exists($n, $a); });
t(13, function(){ $a=[]; $n=null; $a[$n] ??= 4; return $a; });
t(14, function(){ $a=[]; $n=null; [$a[$n]] = [5]; return $a; });
t(15, function(){ $o=new ArrayObject(['' => 1]); $n=null; return $o[$n]; });
t(16, function(){ $s='abc'; $n=null; return $s[$n]; });
t(17, function(){ $a=[''=>3]; $n=null; foreach ([7] as $a[$n]); return $a; });
t(18, function(){ $a=[''=>['x'=>1]]; $n=null; return $a[$n]['x']; });
t(19, function(){ $a=[''=>['x'=>1]]; $n=null; $a[$n]['x'] = 2; return $a; });
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"#1 [Using null as an array offset is deprecated, use an empty string instead@3]{"":1}
#2 [Using null as an array offset is deprecated, use an empty string instead@4]3
#3 [Using null as an array offset is deprecated, use an empty string instead@5]true
#4 [Using null as an array offset is deprecated, use an empty string instead@6]{"":5}
#5 []
#6 [Using null as an array offset is deprecated, use an empty string instead@8]{"":4}
#7 [Using null as an array offset is deprecated, use an empty string instead@9]{"":1}
#8 [Using null as an array offset is deprecated, use an empty string instead@10]3
#9 [Using null as an array offset is deprecated, use an empty string instead@11]{"":[1,2]}
#10 [Using null as an array offset is deprecated, use an empty string instead@12]false
#11 [Using null as an array offset is deprecated, use an empty string instead@13]{"":9}
#12 [Using null as the key parameter for array_key_exists() is deprecated, use an empty string instead@14]true
#13 [Using null as an array offset is deprecated, use an empty string instead@15][Using null as an array offset is deprecated, use an empty string instead@15]{"":4}
#14 [Using null as an array offset is deprecated, use an empty string instead@16]{"":5}
#15 [Using null as an array offset is deprecated, use an empty string instead@17]1
#16 [String offset cast occurred@18]"a"
#17 [Using null as an array offset is deprecated, use an empty string instead@19]{"":7}
#18 [Using null as an array offset is deprecated, use an empty string instead@20]1
#19 [Using null as an array offset is deprecated, use an empty string instead@21]{"":{"x":2}}"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn null_as_an_array_offset_on_the_quiet_fetches() {
    let script = r##"set_error_handler(function($n,$s,$f,$l){ echo "[$s@$l]"; return true; });
function t($l,$f){ echo "#$l "; try { echo json_encode($f()); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(); } echo "\n"; }
class H { public $a = ['' => ['' => 5]]; public static $s = ['' => 1]; }
t(1, function(){ $n=null; $u=null; return isset($u[$n]); });
t(2, function(){ $n=null; $s='abc'; return [isset($s[$n]), $s[$n] ?? 'd']; });
t(3, function(){ $n=null; $h=new H; return [isset($h->a[$n]), isset($h->a[$n][$n]), empty($h->a[$n][$n]), $h->a[$n][$n] ?? 0]; });
t(4, function(){ $n=null; return [isset(H::$s[$n]), H::$s[$n] ?? 0, H::$s[$n]]; });
t(5, function(){ $n=null; $a=[''=>[''=>1]]; return [isset($a[$n][$n]), $a[$n][$n] ?? 0, isset($a['x'][$n]), isset($a[$n]['x'][$n])]; });
t(6, function(){ $n=null; $h=new H; $h->a[$n] = 1; $h->a[$n] .= 'x'; unset($h->a[$n]); return $h->a; });
t(7, function(){ $n=null; $a=[]; $a[$n][$n] = 1; $a[$n][$n]++; return $a; });
t(8, function(){ $a=[]; $a[] = 1; $a[null] ??= 2; return $a; });
t(9, function(){ $n=null; $a=['' => 1]; $f = function(&$r){ $r = 2; }; $f($a[$n]); return $a; });
t(10, function(){ $n=null; $a=['' => 1]; foreach ($a as $k => &$v) {} return array_key_exists($n, $a); });
t(11, function(){ $n=null; $a=['' => [3,4]]; [$x, $y] = $a[$n]; ['' => $z] = $a; [$n => $w] = $a; return [$x,$y,$z,$w]; });
t(12, function(){ $n=null; $a=['' => 1]; return [compact('n'), array_flip([1]), key_exists($n, $a)]; });
t(13, function(){ $n=null; $a = [$n => 1, null => 2]; return $a; });
t(14, function(){ $n=null; $a=[''=>1]; return match(true) { isset($a[$n]) => 'set', default => 'no' }; });
t(15, function(){ $n=null; $a=[''=>1]; static $st = ['' => 2]; return [$st[$n], isset($st[$n])]; });
t(16, function(){ $n=null; $a=[''=>1]; $g = (function() use ($a, $n) { yield $a[$n]; yield isset($a[$n]); })(); return iterator_to_array($g); });
t(17, function(){ $n=null; $GLOBALS['zz'] = ['' => 1]; return [isset($GLOBALS['zz'][$n]), $GLOBALS['zz'][$n]]; });
t(18, function(){ $n=null; $a=[''=>1]; return [array_key_exists(null, $a), isset($a[null]), $a[null] ?? 0, empty($a[null])]; });
t(19, function(){ $u = null; return [$u[null] ?? 'd', isset($u[null]), $u[null]]; });
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"#1 false
#2 [true,"a"]
#3 [Using null as an array offset is deprecated, use an empty string instead@6][Using null as an array offset is deprecated, use an empty string instead@6][Using null as an array offset is deprecated, use an empty string instead@6][Using null as an array offset is deprecated, use an empty string instead@6][Using null as an array offset is deprecated, use an empty string instead@6][Using null as an array offset is deprecated, use an empty string instead@6][Using null as an array offset is deprecated, use an empty string instead@6][true,true,false,5]
#4 [Using null as an array offset is deprecated, use an empty string instead@7][Using null as an array offset is deprecated, use an empty string instead@7][Using null as an array offset is deprecated, use an empty string instead@7][true,1,1]
#5 [Using null as an array offset is deprecated, use an empty string instead@8][Using null as an array offset is deprecated, use an empty string instead@8][Using null as an array offset is deprecated, use an empty string instead@8][Using null as an array offset is deprecated, use an empty string instead@8][Using null as an array offset is deprecated, use an empty string instead@8][true,1,false,false]
#6 [Using null as an array offset is deprecated, use an empty string instead@9][Using null as an array offset is deprecated, use an empty string instead@9][]
#7 [Using null as an array offset is deprecated, use an empty string instead@10][Using null as an array offset is deprecated, use an empty string instead@10][Using null as an array offset is deprecated, use an empty string instead@10][Using null as an array offset is deprecated, use an empty string instead@10]{"":{"":2}}
#8 [Using null as an array offset is deprecated, use an empty string instead@11][Using null as an array offset is deprecated, use an empty string instead@11]{"0":1,"":2}
#9 [Using null as an array offset is deprecated, use an empty string instead@12]{"":2}
#10 [Using null as the key parameter for array_key_exists() is deprecated, use an empty string instead@13]true
#11 [Using null as an array offset is deprecated, use an empty string instead@14][Using null as an array offset is deprecated, use an empty string instead@14][3,4,[3,4],[3,4]]
#12 [Using null as the key parameter for array_key_exists() is deprecated, use an empty string instead@15][{"n":null},{"1":0},true]
#13 [Using null as an array offset is deprecated, use an empty string instead@16][Using null as an array offset is deprecated, use an empty string instead@16]{"":2}
#14 [Using null as an array offset is deprecated, use an empty string instead@17]"set"
#15 [Using null as an array offset is deprecated, use an empty string instead@18][Using null as an array offset is deprecated, use an empty string instead@18][2,true]
#16 [Using null as an array offset is deprecated, use an empty string instead@19][Using null as an array offset is deprecated, use an empty string instead@19][1,true]
#17 [Using null as an array offset is deprecated, use an empty string instead@20][Using null as an array offset is deprecated, use an empty string instead@20][true,1]
#18 [Using null as the key parameter for array_key_exists() is deprecated, use an empty string instead@21][Using null as an array offset is deprecated, use an empty string instead@21][Using null as an array offset is deprecated, use an empty string instead@21][Using null as an array offset is deprecated, use an empty string instead@21][true,true,1,false]
#19 [Trying to access array offset on null@22]["d",false,null]"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}
