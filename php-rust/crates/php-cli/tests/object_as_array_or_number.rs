//! S-195 p.72 — an object that is not ArrayAccess used as an array throws in every READ (plain, isset, empty, ??,
//! by reference, through property paths); an object against an int or a float reads as 1 under the warning
//! "Object of class X could not be converted to int|float" (casts, intval/floatval/settype, comparisons).
//! Expected output = PHP 8.5.7 on the same script. Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

#[test]
fn object_offset_read_throws() {
    let script = r##"set_error_handler(function($n,$s,$f,$l){ echo "[$s@$l]"; return true; });
function t($l,$f){ echo "#$l "; try { echo json_encode($f()), "\n"; } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(),"\n"; } }
class P { public $a = 1; }
t(1, function(){ $c=new stdClass; return $c == 1; });
t(2, function(){ $c=new stdClass; return (int)$c; });
t(3, function(){ $c=new P; return [(float)$c, intval($c), $c == 1.0, 1 == $c, $c != 2]; });
t(4, function(){ $c=new stdClass; return $c[0]; });
t(5, function(){ $c=new P; return $c['a']; });
t(6, function(){ $c=new P; return isset($c['a']); });
t(7, function(){ $c=new P; return $c['a'] ?? 'd'; });
t(8, function(){ $c=new P; $c['a'] = 1; });
t(9, function(){ $c=new P; $c[] = 1; });
t(10, function(){ $c=new P; unset($c['a']); });
t(11, function(){ $c=new P; return empty($c['a']); });
t(12, function(){ $c=new P; return $c['a']['b']; });
t(13, function(){ $c=new P; $c['a']['b'] = 1; });
t(14, function(){ $c=new P; $c['a']++; });
t(15, function(){ $c=new P; $r = &$c['a']; });
t(16, function(){ $c=new P; return $c < 5; });
t(17, function(){ $c=new P; return $c <=> 1; });
t(18, function(){ $c=new P; return [$c == true, $c == null, $c == 'x', $c == [1]]; });
t(19, function(){ $c=new P; return (bool)$c; });
t(20, function(){ $c=new P; return [$c == 0, 0 == $c, $c > 0, $c === 1]; });
t(21, function(){ $c=function(){}; return [$c == 1, (int)$c]; });
t(22, function(){ $c=function(){}; return $c[0]; });
t(25, function(){ $c=new P; switch ($c) { case 1: return 'one'; default: return 'def'; } });
t(26, function(){ $c=new P; return match(true) { $c == 1 => 'm', default => 'd' }; });
t(27, function(){ $c=new P; return [(array)$c, (string)(int)$c]; });
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"#1 [Object of class stdClass could not be converted to int@4]true
#2 [Object of class stdClass could not be converted to int@5]1
#3 [Object of class P could not be converted to float@6][Object of class P could not be converted to int@6][Object of class P could not be converted to float@6][Object of class P could not be converted to int@6][Object of class P could not be converted to int@6][1,1,true,true,true]
#4 Error:Cannot use object of type stdClass as array
#5 Error:Cannot use object of type P as array
#6 Error:Cannot use object of type P as array
#7 Error:Cannot use object of type P as array
#8 Error:Cannot use object of type P as array
#9 Error:Cannot use object of type P as array
#10 Error:Cannot use object of type P as array
#11 Error:Cannot use object of type P as array
#12 Error:Cannot use object of type P as array
#13 Error:Cannot use object of type P as array
#14 Error:Cannot use object of type P as array
#15 Error:Cannot use object of type P as array
#16 [Object of class P could not be converted to int@19]true
#17 [Object of class P could not be converted to int@20]0
#18 [true,false,false,false]
#19 true
#20 [Object of class P could not be converted to int@23][Object of class P could not be converted to int@23][Object of class P could not be converted to int@23][false,false,true,false]
#21 [Object of class Closure could not be converted to int@24][Object of class Closure could not be converted to int@24][true,1]
#22 Error:Cannot use object of type Closure as array
#25 [Object of class P could not be converted to int@26]"one"
#26 [Object of class P could not be converted to int@27]"m"
#27 [Object of class P could not be converted to int@28][{"a":1},"1"]"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn object_offset_quiet_fetches_throw() {
    let script = r##"set_error_handler(function($n,$s,$f,$l){ echo "[$s@$l]"; return true; });
function t($l,$f){ echo "#$l "; try { echo json_encode($f()), "\n"; } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(),"\n"; } }
class P { public $a = 1; public $o; public static $so; function __construct(){ $this->o = new stdClass; } function r(){ return $this->o['k']; } function i(){ return isset($this->o['k']); } function e(){ return empty($this->o['k']); } function c(){ return $this->o['k'] ?? 'd'; } function n(){ return isset($this->o['k']['j']); } }
class AA implements ArrayAccess { public $d = []; function offsetExists($k): bool { return isset($this->d[$k]); } function offsetGet($k): mixed { return $this->d[$k]; } function offsetSet($k, $v): void { $this->d[$k] = $v; } function offsetUnset($k): void { unset($this->d[$k]); } }
t(1, function(){ return (new P)->r(); });
t(2, function(){ return (new P)->i(); });
t(3, function(){ return (new P)->e(); });
t(4, function(){ return (new P)->c(); });
t(5, function(){ return (new P)->n(); });
t(6, function(){ $a = ['o' => new P]; return $a['o']['k']; });
t(7, function(){ $a = ['o' => new P]; return isset($a['o']['k']); });
t(8, function(){ $a = ['o' => new P]; return $a['o']['k'] ?? 'd'; });
t(9, function(){ $a = ['o' => new P]; return empty($a['o']['k']['z']); });
t(10, function(){ $o = new AA; $o['x'] = new P; return isset($o['x']['k']); });
t(11, function(){ $o = new AA; $o['x'] = new P; return $o['x']['k'] ?? 'd'; });
t(12, function(){ $o = new AA; $o['x'] = new P; return $o['x']['k']; });
t(13, function(){ P::$so = new P; return P::$so['k']; });
t(14, function(){ P::$so = new P; return isset(P::$so['k']); });
t(15, function(){ $o = new P; return "v=$o[k]"; });
t(16, function(){ $o = new P; [$x] = $o; return $x; });
t(17, function(){ $o = new P; ['a' => $x] = $o; return $x; });
t(18, function(){ $o = new P; foreach ($o['a'] as $v) {} return 1; });
t(19, function(){ $o = new P; return strlen($o['a']); });
t(20, function(){ $o = new P; return $o['a']->x; });
t(21, function(){ $o = new P; return $o['a'](); });
t(22, function(){ $o = new ArrayObject(['a' => 1]); return [$o['a'], isset($o['a']), isset($o['z']), $o['z'] ?? 'd', empty($o['a'])]; });
t(24, function(){ $o = new SplObjectStorage; $k = new stdClass; $o[$k] = 3; return [$o[$k], isset($o[$k])]; });
t(25, function(){ $o = new WeakMap; $k = new stdClass; $o[$k] = 3; return [$o[$k], isset($o[$k]), $o[$k] ?? 'd']; });
t(26, function(){ $o = new ArrayIterator([1, 2]); return [$o[1], isset($o[5]), $o[0] ?? 'd']; });
t(27, function(){ $o = new SplDoublyLinkedList; $o->push(4); return [$o[0], isset($o[0]), isset($o[3])]; });
t(28, function(){ $g = (function(){ yield 1; })(); return $g[0]; });
t(29, function(){ $g = (function(){ yield 1; })(); return isset($g[0]); });
t(30, function(){ $f = fn() => 1; return $f['a'] ?? 'd'; });
t(31, function(){ $o = new P; return isset($o['a'], $o['b']); });
t(32, function(){ $o = new P; return $o[0][1] ?? 'd'; });
t(33, function(){ $o = null; return [$o['a'] ?? 'd', isset($o['a']['b'])]; });
t(34, function(){ $o = new P; return array_key_exists('a', $o); });
t(35, function(){ $o = new P; $x = &$o['a']; return 1; });
t(36, function(){ $o = new P; return (function(&$r){ return 1; })($o['a']); });
t(37, function(){ $o = new AA; $o['x'] = 1; return [isset($o['x']['k']), $o['x']['k'] ?? 'd']; });
t(38, function(){ $e = new Exception('m'); return $e['x'] ?? 'd'; });
t(39, function(){ $o = new P; return isset($o->o['k']); });
t(40, function(){ $o = new P; return $o->o['k'] ?? 'd'; });
t(41, function(){ $o = new P; return $o->o['k']; });
t(42, function(){ $o = new P; return empty($o->o['k']); });
t(43, function(){ $o = new P; return isset($o->a['k']); });
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"#1 Error:Cannot use object of type stdClass as array
#2 Error:Cannot use object of type stdClass as array
#3 Error:Cannot use object of type stdClass as array
#4 Error:Cannot use object of type stdClass as array
#5 Error:Cannot use object of type stdClass as array
#6 Error:Cannot use object of type P as array
#7 Error:Cannot use object of type P as array
#8 Error:Cannot use object of type P as array
#9 Error:Cannot use object of type P as array
#10 Error:Cannot use object of type P as array
#11 Error:Cannot use object of type P as array
#12 Error:Cannot use object of type P as array
#13 Error:Cannot use object of type P as array
#14 Error:Cannot use object of type P as array
#15 Error:Cannot use object of type P as array
#16 Error:Cannot use object of type P as array
#17 Error:Cannot use object of type P as array
#18 Error:Cannot use object of type P as array
#19 Error:Cannot use object of type P as array
#20 Error:Cannot use object of type P as array
#21 Error:Cannot use object of type P as array
#22 [1,true,false,"d",false]
#24 [3,true]
#25 [3,true,3]
#26 [2,false,1]
#27 [4,true,false]
#28 Error:Cannot use object of type Generator as array
#29 Error:Cannot use object of type Generator as array
#30 Error:Cannot use object of type Closure as array
#31 Error:Cannot use object of type P as array
#32 Error:Cannot use object of type P as array
#33 ["d",false]
#34 TypeError:array_key_exists(): Argument #2 ($array) must be of type array, P given
#35 Error:Cannot use object of type P as array
#36 Error:Cannot use object of type P as array
#37 [false,"d"]
#38 Error:Cannot use object of type Exception as array
#39 Error:Cannot use object of type stdClass as array
#40 Error:Cannot use object of type stdClass as array
#41 Error:Cannot use object of type stdClass as array
#42 Error:Cannot use object of type stdClass as array
#43 false"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn object_against_numbers() {
    let script = r##"set_error_handler(function($n,$s,$f,$l){ echo "[$s@$l]"; return true; });
function t($l,$f){ echo "#$l "; try { echo json_encode($f()), "\n"; } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(),"\n"; } }
class P { public $a = 1; }
enum E { case A; }
enum B: int { case One = 1; }
t(1, function(){ $c = new P; return [$c == '1', $c == 'P', '1' == $c]; });
t(2, function(){ $c = new P; return [$c == true, $c == false, $c == null, null == $c]; });
t(3, function(){ $c = new P; return [$c == [1], $c == [], $c < [1], $c > [1]]; });
t(4, function(){ $c = new P; return [$c <=> 1.5, 1.5 <=> $c, $c > 0.5, $c >= 1, $c <= 1, $c != 1]; });
t(5, function(){ return [E::A == 1, (int)E::A, B::One == 1, B::One <=> 2]; });
t(6, function(){ $d = new DateTime('2020-01-01'); return [$d == 1, (int)$d, (float)$d]; });
t(7, function(){ $f = fn() => 1; return [$f < 2, $f == 1.0, (float)$f, intval($f), floatval($f)]; });
t(8, function(){ $g = (function(){ yield 1; })(); return [$g == 1, (int)$g]; });
t(9, function(){ $c = new P; settype($c, 'int'); return $c; });
t(10, function(){ $c = new P; return $c + 0; });
t(11, function(){ $c = new P; return [(bool)$c, !$c, $c ? 1 : 2, $c && true]; });
t(13, function(){ $c = new P; return $c % 2; });
t(17, function(){ $c = new P; switch (1) { case $c: return 'c'; default: return 'd'; } });
t(18, function(){ $c = new P; return match(true) { default => $c == 1 ? 'y' : 'n' }; });
t(19, function(){ $c = new P; $r = &$c; return [$r == 1, (int)$r]; });
t(20, function(){ $c = new P; $i = 1; $i += (int)$c; return [$i, $i == $c]; });
t(21, function(){ $c = new P; return [1 <=> $c, 2 > $c, 0 < $c, 1.0 == $c]; });
t(22, function(){ $c = new P; return [$c == 1 && $c == 1, $c === 1, $c !== 1]; });
t(23, function(){ $c = new P; return [is_numeric($c), (string)(int)$c, (array)$c == 1]; });
t(24, function(){ $c = new P; return [$c == PHP_INT_MAX, $c == NAN, $c < INF]; });
t(26, function(){ $c = new P; $d = new P; return [$c == $d, $c <=> $d, $c == new stdClass]; });
t(28, function(){ $c = new P; return [boolval($c), (int)!$c, round((float)$c)]; });
t(29, function(){ $c = new ArrayObject([1]); return [$c == 1, (int)$c, count($c)]; });
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"#1 [false,false,false]
#2 [true,false,false,false]
#3 [false,false,false,true]
#4 [Object of class P could not be converted to float@9][Object of class P could not be converted to float@9][Object of class P could not be converted to float@9][Object of class P could not be converted to int@9][Object of class P could not be converted to int@9][Object of class P could not be converted to int@9][-1,1,true,true,true,false]
#5 [Object of class E could not be converted to int@10][false,1,false,1]
#6 [Object of class DateTime could not be converted to int@11][Object of class DateTime could not be converted to int@11][Object of class DateTime could not be converted to float@11][true,1,1]
#7 [Object of class Closure could not be converted to int@12][Object of class Closure could not be converted to float@12][Object of class Closure could not be converted to float@12][Object of class Closure could not be converted to int@12][Object of class Closure could not be converted to float@12][true,true,1,1,1]
#8 [Object of class Generator could not be converted to int@13][Object of class Generator could not be converted to int@13][true,1]
#9 [Object of class P could not be converted to int@14]1
#10 TypeError:Unsupported operand types: P + int
#11 [true,false,1,true]
#13 TypeError:Unsupported operand types: P % int
#17 [Object of class P could not be converted to int@18]"c"
#18 [Object of class P could not be converted to int@19]"y"
#19 [Object of class P could not be converted to int@20][Object of class P could not be converted to int@20][true,1]
#20 [Object of class P could not be converted to int@21][Object of class P could not be converted to int@21][2,false]
#21 [Object of class P could not be converted to int@22][Object of class P could not be converted to int@22][Object of class P could not be converted to int@22][Object of class P could not be converted to float@22][0,true,true,true]
#22 [Object of class P could not be converted to int@23][Object of class P could not be converted to int@23][true,false,true]
#23 [Object of class P could not be converted to int@24][false,"1",false]
#24 [Object of class P could not be converted to int@25][Object of class P could not be converted to float@25][Object of class P could not be converted to float@25][false,false,true]
#26 [true,0,false]
#28 [Object of class P could not be converted to float@27][true,0,1]
#29 [Object of class ArrayObject could not be converted to int@28][Object of class ArrayObject could not be converted to int@28][true,1,1]"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn object_offset_by_reference() {
    let script = r##"set_error_handler(function($n,$s,$f,$l){ echo "[$s@$l]"; return true; });
function t($l,$f){ echo "#$l "; try { echo json_encode($f()), "\n"; } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(),"\n"; } }
class AA implements ArrayAccess { public $d = []; function offsetExists($k): bool { return isset($this->d[$k]); } function &offsetGet($k): mixed { if (!isset($this->d[$k])) $this->d[$k] = null; return $this->d[$k]; } function offsetSet($k, $v): void { $this->d[$k] = $v; } function offsetUnset($k): void { unset($this->d[$k]); } }
class H { public $aa; public $ao; function __construct(){ $this->aa = new AA; $this->ao = new ArrayObject([1,2]); } }
t(5, function(){ $o = new AA; foreach ([1] as $o['z']) {} return $o->d; });
t(11, function(){ $o = new stdClass; $o->p = new stdClass; $f = function(&$r){ }; $f($o->p['k']); return 1; });
t(12, function(){ $o = new stdClass; $a = [&$o]; $x = &$a[0]['k']; return 1; });
t(13, function(){ $o = new stdClass; preg_match('/a/', 'a', $o['m']); return 1; });
t(14, function(){ $h = new H; return [isset($h->zz['a']), empty($h->zz['a']), isset($h->aa->d['a'])]; });
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"#5 {"z":1}
#11 Error:Cannot use object of type stdClass as array
#12 Error:Cannot use object of type stdClass as array
#13 Error:Cannot use object of type stdClass as array
#14 [false,true,false]"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}
