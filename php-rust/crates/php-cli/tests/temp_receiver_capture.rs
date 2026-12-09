//! S-195 p.67 — the temporary receiver of a method dies when the method returns (a regression of p.54 against s192);
//! `function() use ($u)` with `$u` undefined warns at the line of the `use` variable. Expected output = PHP 8.5.7
//! on the same script. Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

#[test]
fn a_temporary_receiver_dies_when_its_method_returns() {
    let script = r##"class P { public $w; public $n = 0;
  function __destruct(){ echo "[d", $this->n, "]"; }
  function ser(){ return unserialize(serialize($this))->w; }
  function ser2(){ $o = unserialize(serialize($this)); return $o->w; }
  function __wakeup(){ $this->w = 'w'; $this->n = 9; }
  function cl(){ $c = clone $this; return $c->w; }
  function __clone(){ $this->w = 'c'; $this->n = 7; }
  function tmp(){ return (clone $this)->w; }
  function mk(){ return (new P)->w; }
  function us(){ return unserialize('O:1:"P":2:{s:1:"w";N;s:1:"n";i:3;}')->n; }
}
function t($l, callable $f){ echo "#$l "; try { $r = $f(); echo json_encode($r), "\n"; } catch (\Throwable $e) { echo get_class($e), "\n"; } }
foreach (['ser','ser2','cl','tmp','mk','us'] as $m) t($m, fn() => (new P)->$m());
t('direct', function(){ return unserialize(serialize(new P))->w; });
t('direct2', function(){ $s = serialize(new P); echo "|"; $r = unserialize($s)->w; echo "|"; return $r; });
echo "end\n";
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"#ser [d9][d0]"w"
#ser2 [d9][d0]"w"
#cl [d7][d0]"c"
#tmp [d7][d0]"c"
#mk [d0][d0]null
#us [d9][d0]9
#direct [d0][d9]"w"
#direct2 [d0]|[d9]|"w"
end"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn capturing_an_undefined_variable_by_value_warns_at_its_line() {
    let script = r##"set_error_handler(function($n,$s,$f,$l){ echo "[$s@$l]"; return true; });
function t($l,$f){ echo "#$l "; try { echo json_encode($f()); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(); } echo "\n"; }
t(1, function(){ $x = function() use ($u) { return $u; }; return $x(); });
t(2, function(){ $x = function() use (
  $u,
  $v) { return [$u, $v]; }; return $x(); });
t(3, function(){ $x = function() use (&$u) { return $u; }; return [$x(), isset($u), array_key_exists('u', get_defined_vars())]; });
t(4, function(){ $x = fn() => $u; return $x(); });
t(5, function(){ $x = static function() use ($u) { return isset($u); }; return $x(); });
t(6, function(){ $a = 1; $x = function() use ($a, $u, $a2) { return func_num_args(); }; return $x(); });
t(7, function(){ $x = fn() => fn() => $zz; return $x()(); });
t(8, function(){ $x = function() use ($u) { return get_defined_vars(); }; return $x(); });
t(9, function(){ return (function() use ($q) { return $q ?? 'd'; })(); });
t(10, function(){ $f = fn() => isset($nn) ? 1 : 0; return $f(); });
t(11, function(){ $f = fn() => $nn ?? 'dflt'; return $f(); });
t(12, function(){ $f = fn($p) => $p + $free; return $f(1); });
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"#1 [Undefined variable $u@3]null
#2 [Undefined variable $u@5][Undefined variable $v@6][null,null]
#3 [null,false,true]
#4 [Undefined variable $u@8]null
#5 [Undefined variable $u@9]false
#6 [Undefined variable $u@10][Undefined variable $a2@10]0
#7 [Undefined variable $zz@11]null
#8 [Undefined variable $u@12]{"u":null}
#9 [Undefined variable $q@13]"d"
#10 0
#11 "dflt"
#12 [Undefined variable $free@16]1"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}
