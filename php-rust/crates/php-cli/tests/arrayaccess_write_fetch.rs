//! S-195 p.74 — a write fetch through an ArrayAccess object (`$x = &$aa['k']`, a by-reference argument,
//! `$aa['k']['j'] = v`, `$aa['k']++`): what `function &offsetGet` returns is the element; a by-value result is
//! a temporary under "Indirect modification of overloaded element"; ArrayObject and ArrayIterator hand out their
//! storage slot and cast to the array they wrap. Expected output = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

#[test]
fn arrayaccess_element_by_reference() {
    let script = r##"set_error_handler(function($n,$s,$f,$l){ echo "[$s@$l]"; return true; });
function t($l,$f){ echo "#$l "; try { echo json_encode($f()), "\n"; } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(),"\n"; } }
class RA implements ArrayAccess { public $d = []; function offsetExists($k): bool { return isset($this->d[$k]); } function &offsetGet($k): mixed { if (!isset($this->d[$k])) $this->d[$k] = null; return $this->d[$k]; } function offsetSet($k, $v): void { echo "[set]"; $this->d[$k] = $v; } function offsetUnset($k): void { unset($this->d[$k]); } }
class VA implements ArrayAccess { public $d = ['a' => [1], 'o' => null]; function __construct() { $this->d['o'] = new stdClass; } function offsetExists($k): bool { return isset($this->d[$k]); } function offsetGet($k): mixed { return $this->d[$k] ?? null; } function offsetSet($k, $v): void { echo "[set]"; $this->d[$k] = $v; } function offsetUnset($k): void { unset($this->d[$k]); } }
class SubAO extends ArrayObject { function offsetGet($k): mixed { echo "[get $k]"; return parent::offsetGet($k); } }
class H { public $ra; public $va; public $ao; static $s; function __construct(){ $this->ra = new RA; $this->va = new VA; $this->ao = new ArrayObject(['a' => [1]]); } function w(){ $this->ra['k'][] = 1; $this->ao['a'][] = 2; $x = &$this->ra['z']; $x = 7; return [$this->ra->d, (array)$this->ao]; } }
t(1, function(){ $o = new RA; $o['m']['n'] = 1; $o['m']['p'][] = 2; return $o->d; });
t(2, function(){ $o = new VA; $o['a']['n'] = 1; return $o->d['a']; });
t(3, function(){ $o = new VA; $o['o']->p = 1; $x = &$o['o']; return [$o->d['o'], $x]; });
t(4, function(){ $o = new VA; $x = &$o['a']; $x[] = 9; return $o->d['a']; });
t(5, function(){ $o = new ArrayObject(['a' => [1]]); $o['a'][] = 2; $o['b']['c'] = 3; return (array)$o; });
t(6, function(){ $o = new ArrayObject([1, 2]); $x = &$o[0]; $x = 9; $y = &$o['new']; return (array)$o; });
t(7, function(){ $o = new ArrayIterator([1, 2]); $x = &$o[1]; $x = 9; return $o->getArrayCopy(); });
t(8, function(){ $o = new SubAO(['a' => [1]]); $x = &$o['a']; $x = 5; return (array)$o; });
t(9, function(){ $o = new SubAO(['a' => [1]]); $o['a'][] = 5; return (array)$o; });
t(10, function(){ return (new H)->w(); });
t(11, function(){ H::$s = new RA; $x = &H::$s['q']; $x = 3; H::$s['r']['s'] = 4; return H::$s->d; });
t(12, function(){ $o = new RA; unset($o['m']['n']); $o['m'] = ['n' => 1, 'k' => 2]; unset($o['m']['n']); return $o->d; });
t(13, function(){ $o = new ArrayObject(['a' => ['x' => 1, 'y' => 2]]); unset($o['a']['x']); return (array)$o; });
t(14, function(){ $o = new RA; foreach ([1, 2] as $o['it']) {} return $o->d; });
t(15, function(){ $o = new RA; $f = function(&$r){ $r = 4; }; $f($o['q']); $f($o['w']['e']); return $o->d; });
t(16, function(){ $o = new ArrayObject([]); $f = function(&$r){ $r[] = 4; }; $f($o['q']); return (array)$o; });
t(17, function(){ $o = new RA; $x = &$o['a']['b']; $x = 1; $y = &$o['a']['c']['d']; $y = 2; return $o->d; });
t(18, function(){ $o = new RA; $o['n']++; $o['n'] += 5; $o['s'] .= 'x'; return $o->d; });
t(19, function(){ $o = new RA; [$o['a'], $o['b']] = [1, 2]; return $o->d; });
t(20, function(){ $o = new SplFixedArray(2); $o[0] = [1]; $o[0][] = 2; return $o->toArray(); });
t(21, function(){ $o = new SplObjectStorage; $k = new stdClass; $o[$k] = [1]; $o[$k][] = 2; return $o[$k]; });
t(22, function(){ $o = new RA; $o['a'] = 1; $x = &$o['a']; unset($x); $x = 5; return $o->d; });
t(23, function(){ $o = new RA; $g = function() use ($o) { global $zz; $zz = $o; }; $g(); global $zz; $r = &$zz['g']; $r = 1; return $o->d; });
t(24, function(){ $a = [new RA]; $x = &$a[0]['k']; $x = 2; $a[0]['l']['m'] = 3; return $a[0]->d; });
t(25, function(){ $o = new RA; $o['list'] = [3, 1, 2]; sort($o['list']); array_push($o['list'], 9); return $o->d; });
t(26, function(){ $o = new ArrayObject(['list' => [3, 1, 2]]); sort($o['list']); return (array)$o; });
t(27, function(){ $o = new VA; sort($o['a']); return $o->d['a']; });
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"#1 {"m":{"n":1,"p":[2]}}
#2 [Indirect modification of overloaded element of VA has no effect@8][1]
#3 [{"p":1},{"p":1}]
#4 [Indirect modification of overloaded element of VA has no effect@10][1]
#5 {"a":[1,2],"b":{"c":3}}
#6 {"0":9,"1":2,"new":null}
#7 [1,9]
#8 [get a][Indirect modification of overloaded element of SubAO has no effect@14]{"a":[1]}
#9 [get a][Indirect modification of overloaded element of SubAO has no effect@15]{"a":[1]}
#10 [{"k":[1],"z":7},{"a":[1,2]}]
#11 {"q":3,"r":{"s":4}}
#12 [set]{"m":{"k":2}}
#13 {"a":{"y":2}}
#14 [set][set]{"it":2}
#15 {"q":4,"w":{"e":4}}
#16 {"q":[4]}
#17 {"a":{"b":1,"c":{"d":2}}}
#18 [set][set]{"n":6,"s":"x"}
#19 [set][set]{"a":1,"b":2}
#20 [Indirect modification of overloaded element of SplFixedArray has no effect@26][[1],null]
#21 [Indirect modification of overloaded element of SplObjectStorage has no effect@27][1]
#22 [set]{"a":1}
#23 {"g":1}
#24 {"k":2,"l":{"m":3}}
#25 [set]{"list":[1,2,3,9]}
#26 {"list":[1,2,3]}
#27 [Indirect modification of overloaded element of VA has no effect@33][1]"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn arrayaccess_element_incdec() {
    let script = r##"set_error_handler(function($n,$s,$f,$l){ echo "[$s@$l]"; return true; });
function t($l,$f){ echo "#$l "; try { echo json_encode($f()), "\n"; } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(),"\n"; } }
class RA implements ArrayAccess { public $d = []; function offsetExists($k): bool { return isset($this->d[$k]); } function &offsetGet($k): mixed { echo "[get]"; if (!isset($this->d[$k])) $this->d[$k] = null; return $this->d[$k]; } function offsetSet($k, $v): void { echo "[set]"; $this->d[$k] = $v; } function offsetUnset($k): void { unset($this->d[$k]); } }
class VA implements ArrayAccess { public $d = ['n' => 1]; function offsetExists($k): bool { return isset($this->d[$k]); } function offsetGet($k): mixed { echo "[get]"; return $this->d[$k] ?? null; } function offsetSet($k, $v): void { echo "[set]"; $this->d[$k] = $v; } function offsetUnset($k): void { unset($this->d[$k]); } }
t(1, function(){ $o = new RA; $r = $o['n']++; return [$r, $o->d]; });
t(2, function(){ $o = new RA; $r = ++$o['n']; return [$r, $o->d]; });
t(3, function(){ $o = new RA; $r = $o['n']--; return [$r, $o->d]; });
t(4, function(){ $o = new VA; $r = $o['n']++; return [$r, $o->d]; });
t(5, function(){ $o = new VA; $r = ++$o['n']; return [$r, $o->d]; });
t(6, function(){ $o = new VA; $r = --$o['zz']; return [$r, $o->d]; });
t(8, function(){ $o = new RA; $r = ($o['n'] += 5); return [$r, $o->d]; });
t(9, function(){ $o = new VA; $r = ($o['n'] .= 'x'); $o['q'] ??= 4; return [$r, $o->d]; });
t(10, function(){ $o = new ArrayObject(['n' => 1]); $o['n'] += 2; $o['z'] ??= 7; $o['n'] ??= 9; return $o->getArrayCopy(); });
t(11, function(){ $o = new RA; $o['q'] ??= 4; $o['q'] ??= 5; return $o->d; });
t(12, function(){ $o = new SplFixedArray(1); $o[0] = 1; $o[0]++; ++$o[0]; return $o->toArray(); });
t(14, function(){ $o = new class([1]) extends ArrayObject { public $pub = 'p'; }; return [(array)$o, get_object_vars($o)]; });
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"#1 [get][null,{"n":1}]
#2 [get][1,{"n":1}]
#3 [get][Decrement on type null has no effect, this will change in the next major version of PHP@7][null,{"n":null}]
#4 [get][Indirect modification of overloaded element of VA has no effect@8][1,{"n":1}]
#5 [get][Indirect modification of overloaded element of VA has no effect@9][2,{"n":1}]
#6 [get][Indirect modification of overloaded element of VA has no effect@10][Decrement on type null has no effect, this will change in the next major version of PHP@10][null,{"n":1}]
#8 [get][set][5,{"n":5}]
#9 [get][set][set]["1x",{"n":"1x","q":4}]
#10 {"n":3,"z":7}
#11 [set][get]{"q":4}
#12 [Indirect modification of overloaded element of SplFixedArray has no effect@15][Indirect modification of overloaded element of SplFixedArray has no effect@15][1]
#14 [[1],{"pub":"p"}]"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn arrayaccess_element_reference_paths() {
    let script = r##"set_error_handler(function($n,$s,$f,$l){ echo "[$s@$l]"; return true; });
function t($l,$f){ echo "#$l "; try { echo json_encode($f()), "\n"; } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(),"\n"; } }
class AA implements ArrayAccess { public $d = []; function offsetExists($k): bool { return isset($this->d[$k]); } function &offsetGet($k): mixed { if (!isset($this->d[$k])) $this->d[$k] = null; return $this->d[$k]; } function offsetSet($k, $v): void { $this->d[$k] = $v; } function offsetUnset($k): void { unset($this->d[$k]); } }
class H { public $aa; public $ao; function __construct(){ $this->aa = new AA; $this->ao = new ArrayObject([1,2]); } }
t(1, function(){ $o = new ArrayObject([1, 2]); $x = &$o[0]; $x = 9; return (array)$o; });
t(2, function(){ $o = new AA; $x = &$o['k']; $x = 9; return $o->d; });
t(3, function(){ $h = new H; $x = &$h->aa['k']; $x = 5; return $h->aa->d; });
t(4, function(){ $h = new H; $x = &$h->ao[1]; $x = 5; return (array)$h->ao; });
t(5, function(){ $o = new AA; foreach ([1] as $o['z']) {} return $o->d; });
t(6, function(){ $o = new AA; $f = function(&$r){ $r = 4; }; $f($o['q']); return $o->d; });
t(7, function(){ $h = new H; $f = function(&$r){ $r = 4; }; $f($h->aa['q']); return $h->aa->d; });
t(8, function(){ $h = new H; $f = function(&$r){ $r = 4; }; $f($h->ao[0]); return (array)$h->ao; });
t(9, function(){ $o = new SplFixedArray(2); $x = &$o[0]; return 1; });
t(10, function(){ $h = new H; $h->aa['m']['n'] = 1; return [isset($h->aa['m']['n']), isset($h->ao[0]), isset($h->ao[7]), empty($h->ao[1]), isset($h->aa['zz']['n'])]; });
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
    let expected = r##"#1 [9,2]
#2 {"k":9}
#3 {"k":5}
#4 [1,5]
#5 {"z":1}
#6 {"q":4}
#7 {"q":4}
#8 [4,2]
#9 [Indirect modification of overloaded element of SplFixedArray has no effect@13]1
#10 [true,true,false,false,false]
#11 Error:Cannot use object of type stdClass as array
#12 Error:Cannot use object of type stdClass as array
#13 Error:Cannot use object of type stdClass as array
#14 [false,true,false]"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}
