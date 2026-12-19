//! S-195, lot 19: a builtin that takes an argument by reference, reached through its name, binds the variable
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn lot19drb_a() {
    check(r##"$a = [1, 2, 3]; $f = 'next'; var_dump($f($a), current($a)); $g = 'end'; var_dump($g($a)); $h = 'reset'; var_dump($h($a)); $pv = 'prev'; var_dump($pv($a)); $s = 'sort'; $b = [3, 1]; var_dump($s($b), $b); $p = 'array_push'; var_dump($p($b, 9), $b); $m = 'preg_match'; var_dump($m('/a/', 'a', $mm), $mm); $sh = 'array_shift'; var_dump($sh($b), $b);"##, r##"int(2)
int(2)
int(3)
int(1)
bool(false)
bool(true)
array(2) {
  [0]=>
  int(1)
  [1]=>
  int(3)
}
int(3)
array(3) {
  [0]=>
  int(1)
  [1]=>
  int(3)
  [2]=>
  int(9)
}
int(1)
array(1) {
  [0]=>
  string(1) "a"
}
int(1)
array(2) {
  [0]=>
  int(3)
  [1]=>
  int(9)
}"##, 0);
}

#[test]
fn lot19drb_b() {
    check(r##"$a = [1, 2]; var_dump(call_user_func('next', $a)); var_dump(current($a)); $c = next(...); var_dump($c($a), current($a)); $b = [3, 1, 2]; var_dump(call_user_func_array('sort', [&$b]), $b); var_dump(call_user_func('sort', $b)); $u = 'usort'; $u($b, fn($x, $y) => $y <=> $x); var_dump($b); $w = 'array_walk'; $w($b, function (&$v, $k) { $v *= 2; }); var_dump($b);"##, r##"Warning: next(): Argument #1 ($array) must be passed by reference, value given in Command line code on line 1
int(2)
int(1)
int(2)
int(2)
bool(true)
array(3) {
  [0]=>
  int(1)
  [1]=>
  int(2)
  [2]=>
  int(3)
}

Warning: sort(): Argument #1 ($array) must be passed by reference, value given in Command line code on line 1
bool(true)
array(3) {
  [0]=>
  int(3)
  [1]=>
  int(2)
  [2]=>
  int(1)
}
array(3) {
  [0]=>
  int(6)
  [1]=>
  int(4)
  [2]=>
  int(2)
}"##, 0);
}

#[test]
fn lot19drb_c() {
    check(r##"$o = new stdClass; $o->l = [3, 1]; $s = 'sort'; $s($o->l); var_dump($o->l); $arr = ['k' => [5, 4]]; $s($arr['k']); var_dump($arr); $n = 'next'; var_dump($n($arr['k']), current($arr['k'])); function t() { $x = [2, 1]; $r = 'rsort'; $r($x); return $x; } var_dump(t()); $pm = 'preg_match_all'; var_dump($pm('/\d/', 'a1b2', $o->m), $o->m); $ps = 'parse_str'; $ps('a=1&b=2', $q); var_dump($q); $sr = 'str_replace'; var_dump($sr('a', 'b', 'aaa', $cnt), $cnt);"##, r##"array(2) {
  [0]=>
  int(1)
  [1]=>
  int(3)
}
array(1) {
  ["k"]=>
  array(2) {
    [0]=>
    int(4)
    [1]=>
    int(5)
  }
}
int(5)
int(5)
array(2) {
  [0]=>
  int(2)
  [1]=>
  int(1)
}
int(2)
array(1) {
  [0]=>
  array(2) {
    [0]=>
    string(1) "1"
    [1]=>
    string(1) "2"
  }
}
array(2) {
  ["a"]=>
  string(1) "1"
  ["b"]=>
  string(1) "2"
}
string(3) "bbb"
int(3)"##, 0);
}

#[test]
fn lot19drb_d() {
    check(r##"$b = array(1=>'one', 2=>'two'); $a =& $b; $current = "current"; $next = "next"; echo $current($a)."\n"; $next($a); echo $current($a)."\n"; var_dump(array_map('current', [[1], [2]])); $x = [1,2,3]; var_dump(array_map('next', [$x]));"##, r##"one
two
array(2) {
  [0]=>
  int(1)
  [1]=>
  int(2)
}

Warning: next(): Argument #1 ($array) must be passed by reference, value given in Command line code on line 1
array(1) {
  [0]=>
  int(2)
}"##, 0);
}

#[test]
fn lot19drb_e() {
    check(r##"try { $e2 = 'end'; $e2($undef2); } catch (TypeError $e) { echo $e->getMessage(), "|", $e->getTraceAsString(), "\n"; } try { $s = 'sort'; $s($u3); } catch (TypeError $e) { echo $e->getMessage(), "|", $e->getTraceAsString(), "\n"; } try { $pm = 'preg_match'; $pm([], 'a', $m); } catch (TypeError $e) { echo $e->getMessage(), "|", $e->getTraceAsString(), "\n"; } $u = 'usort'; $b = [2, 1]; try { $u($b, function ($x, $y) { throw new Exception("in"); }); } catch (Exception $e) { echo $e->getTraceAsString(), "\n"; }"##, r##"end(): Argument #1 ($array) must be of type array, null given|#0 Command line code(1): end(NULL)
#1 {main}
sort(): Argument #1 ($array) must be of type array, null given|#0 Command line code(1): sort(NULL)
#1 {main}
preg_match(): Argument #1 ($pattern) must be of type string, array given|#0 Command line code(1): preg_match(Array, 'a', NULL)
#1 {main}
#0 [internal function]: {closure:Command line code:1}(2, 1)
#1 Command line code(1): usort(Array, Object(Closure))
#2 {main}"##, 0);
}

#[test]
fn lot19drb_f() {
    check(r##"$ss = 'sscanf'; var_dump($ss("12 ab", "%d %s", $i, $w), $i, $w, $ss("7 x", "%d %s")); $am = 'array_multisort'; $z = [2, 1]; $am($z); var_dump($z); $ex = 'exec'; $ex('echo hi', $out, $rc); var_dump($out, $rc); $ic = 'is_callable'; var_dump($ic('strlen', false, $cn), $cn); $pr = 'preg_replace'; var_dump($pr('/a/', 'b', 'aa', -1, $cnt), $cnt, $pr('/a/', 'b', 'aa'));"##, r##"int(2)
int(12)
string(2) "ab"
array(2) {
  [0]=>
  int(7)
  [1]=>
  string(1) "x"
}
array(2) {
  [0]=>
  int(1)
  [1]=>
  int(2)
}
array(1) {
  [0]=>
  string(2) "hi"
}
int(0)
bool(true)
string(6) "strlen"
string(2) "bb"
int(2)
string(2) "bb""##, 0);
}

#[test]
fn lot19drb_g() {
    check(r##"class K { public $l = [3, 1, 2]; function go() { $s = 'sort'; $s($this->l); $n = 'end'; return [$this->l, $n($this->l)]; } } var_dump((new K)->go()); $GLOBALS['gg'] = [2, 1]; function h() { global $gg; $r = 'rsort'; $r($gg); $p = 'array_pop'; return $p($gg); } var_dump(h(), $gg); $st = ['a' => ['b' => [9, 8]]]; $as = 'asort'; $as($st['a']['b']); var_dump($st); $sp = 'array_splice'; $l = [1, 2, 3, 4]; var_dump($sp($l, 1, 2), $l); $se = 'settype'; $v = "5"; $se($v, "integer"); var_dump($v); $ks = 'ksort'; $new = null; try { $ks($new); } catch (TypeError $e) { echo $e->getMessage(), "\n"; }"##, r##"array(2) {
  [0]=>
  array(3) {
    [0]=>
    int(1)
    [1]=>
    int(2)
    [2]=>
    int(3)
  }
  [1]=>
  int(3)
}
int(1)
array(1) {
  [0]=>
  int(2)
}
array(1) {
  ["a"]=>
  array(1) {
    ["b"]=>
    array(2) {
      [1]=>
      int(8)
      [0]=>
      int(9)
    }
  }
}
array(2) {
  [0]=>
  int(2)
  [1]=>
  int(3)
}
array(2) {
  [0]=>
  int(1)
  [1]=>
  int(4)
}
int(5)
ksort(): Argument #1 ($array) must be of type array, null given"##, 0);
}

#[test]
fn lot19drb_h() {
    check(r##"$c = 0; var_dump(call_user_func_array('str_replace', ['search' => 'a', 'replace' => 'b', 'subject' => 'aa', 'count' => &$c]), $c); $m = []; var_dump(call_user_func_array('preg_match', ['pattern' => '/(a)/', 'subject' => 'xa', 'matches' => &$m]), $m); $a = [3, 1, 2]; var_dump(call_user_func_array('usort', ['callback' => fn($x, $y) => $y <=> $x, 'array' => &$a]), $a); var_dump(call_user_func_array('array_splice', ['array' => &$a, 'offset' => 1, 'length' => 1]), $a); var_dump(call_user_func_array('sort', ['array' => &$a]), $a);"##, r##"string(2) "bb"
int(2)
int(1)
array(2) {
  [0]=>
  string(1) "a"
  [1]=>
  string(1) "a"
}
bool(true)
array(3) {
  [0]=>
  int(3)
  [1]=>
  int(2)
  [2]=>
  int(1)
}
array(1) {
  [0]=>
  int(2)
}
array(2) {
  [0]=>
  int(3)
  [1]=>
  int(1)
}
bool(true)
array(2) {
  [0]=>
  int(1)
  [1]=>
  int(3)
}"##, 0);
}
