//! S-195 p.73 — the name of an anonymous class in engine messages stops at the NUL ("class@anonymous"), in an
//! argument TypeError the whole callee name does; the name starts with the parent class or the first interface;
//! serializing one throws. Expected output = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

#[test]
fn anonymous_class_name_in_type_errors() {
    let script = r##"function t($l,$f){ echo "#$l "; try { var_dump($f()); } catch(Throwable $e){ echo get_class($e),':',preg_replace('/, called.*/','',$e->getMessage()),"\n"; } }
t(1, function(){ $c=new class { function m(int $x){} }; $c->m('a'); });
t(2, function(){ $c=new class { static function s(int $x){} }; $c::s([]); });
t(3, function(){ $c=new class { function m(int ...$x){} }; $c->m(1, 'b'); });
t(4, function(){ $c=new class { function m(): int { return 'x'; } }; $c->m(); });
t(5, function(){ $c=new class { function m($a){} }; $c->m(); });
t(6, function(){ $c=new class { public int $p = 0; }; $c->p = 'x'; });
t(7, function(){ $c=new class { function m(int &$x){} }; $v = true; $c->m($v); return $v; });
t(8, function(){ $f=function(int $x){}; $f(true ? null : 1); });
t(9, function(){ $c=new class { function m(float|string &$x){} }; $v = false; $c->m($v); });
t(10, function(){ $c=new class { private function m(){} }; $c->m(); });
t(11, function(){ $c=new class { }; $c->zz(); });
t(12, function(){ $c=new class { const X = 1; }; return $c::Y; });
t(13, function(){ $c=new class { function __construct(int $q = 0){} }; return new $c('s'); });
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"#1 TypeError:class@anonymous(): Argument #1 ($x) must be of type int, string given
#2 TypeError:class@anonymous(): Argument #1 ($x) must be of type int, array given
#3 TypeError:class@anonymous(): Argument #2 must be of type int, string given
#4 TypeError:class@anonymous::m(): Return value must be of type int, string returned
#5 ArgumentCountError:Too few arguments to function class@anonymous::m(), 0 passed in Command line code on line 6 and exactly 1 expected
#6 TypeError:Cannot assign string to property class@anonymous::$p of type int
#7 int(1)
#8 TypeError:{closure:{closure:Command line code:9}:9}(): Argument #1 ($x) must be of type int, null given
#9 NULL
#10 Error:Call to private method class@anonymous::m() from global scope
#11 Error:Call to undefined method class@anonymous::zz()
#12 Error:Undefined constant class@anonymous::Y
#13 TypeError:class@anonymous(): Argument #1 ($q) must be of type int, string given"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn anonymous_class_name_in_messages() {
    let script = r##"set_error_handler(function($n,$s,$f,$l){ echo "[", str_replace("\0", '~', $s), "]"; return true; });
function t($l,$f){ echo "#$l "; try { $r = $f(); echo str_replace("\0", '~', preg_replace('~/[^ :]*/~', '', is_string($r) ? $r : json_encode($r))), "\n"; } catch(Throwable $e){ echo get_class($e),':',str_replace("\0", '~', preg_replace('~/[^ :]*/~', '', preg_replace('/, called.*/','',$e->getMessage()))),"\n"; } }
t(1, function(){ $c=new class { }; return $c->nope; });
t(2, function(){ $c=new class { public readonly int $r; function __construct(){ $this->r = 1; } }; $c->r = 2; });
t(3, function(){ $c=new class { private $p = 1; }; return $c->p; });
t(4, function(){ $c=new class { public int $p; }; return $c->p; });
t(5, function(){ $c=new class { }; return (string)$c; });
t(6, function(){ $c=new class { }; return $c::sm(); });
t(7, function(){ $c=new class { }; return $c::$sp; });
t(8, function(){ $c=new class { }; return serialize($c); });
t(9, function(){ $c=new class { function m(){ return __CLASS__ . '|' . __METHOD__ . '|' . __FUNCTION__; } }; return $c->m(); });
t(10, function(){ $c=new class { function m(){ return (function(){ return __FUNCTION__; })(); } }; return $c->m(); });
t(11, function(){ $c=new class { function m(){ throw new Exception('x'); } }; try { $c->m(); } catch (Exception $e) { return $e->getTraceAsString(); } });
t(13, function(){ $c=new class { }; return $c + 1; });
t(14, function(){ $c=new class { }; return [$c == 1, (int)$c]; });
t(15, function(){ $c=new class { }; return $c[0]; });
t(16, function(){ $c=new class { }; foreach ($c as $k => $v) {} return clone $c instanceof stdClass; });
t(17, function(){ $c=new class { function m(int ...$x){} }; $c->m(...['a' => 'q']); });
t(18, function(){ $c=new class { function m($a){} }; $c->m(b: 1); });
t(19, function(){ $c=new class { function __get($n){ return $this->$n; } }; return $c->zz; });
t(22, function(){ $c=new class { protected function pm(){} }; $c->pm(); });
t(24, function(){ $c=new class { const C = 1; }; return $c::C . constant(get_class($c).'::C'); });
t(25, function(){ $c=new class { public $a; }; $c->a->b = 1; });
t(26, function(){ $c=new class { function m(): static { return new stdClass; } }; return $c->m(); });
t(27, function(){ $c=new class { function m(self $o){} }; $c->m(new stdClass); });
t(28, function(){ $c=new class { }; $f = function(stdClass $o){}; $f($c); });
t(29, function(){ $c=new class { public int $p = 0; }; $c->p = $c; });
t(30, function(){ $c=new class { }; return $c(); });
t(31, function(){ $c=new class { }; unset($c->q); $c->q[] = 1; return is_callable([$c, 'x']) ; });
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"#1 [Undefined property: class@anonymous::$nope]null
#2 Error:Cannot modify readonly property class@anonymous::$r
#3 Error:Cannot access private property class@anonymous::$p
#4 Error:Typed property class@anonymous::$p must not be accessed before initialization
#5 Error:Object of class class@anonymous could not be converted to string
#6 Error:Call to undefined method class@anonymous::sm()
#7 Error:Access to undeclared static property class@anonymous::$sp
#8 Exception:Serialization of 'class@anonymous' is not allowed
#9 class@anonymous~Command line code:11$8|class@anonymous~Command line code:11$8::m|m
#10 {closure:class@anonymous~Command line code:12$9::m():12}
#11 #0 Command line code(13): class@anonymous->m()
#1 Command line code(2): {closure:Command line code:13}()
#2 Command line code(13): t(11, Object(Closure))
#3 {main}
#13 TypeError:Unsupported operand types: class@anonymous + int
#14 [Object of class class@anonymous could not be converted to int][Object of class class@anonymous could not be converted to int][true,1]
#15 Error:Cannot use object of type class@anonymous as array
#16 false
#17 TypeError:class@anonymous(): Argument #1 must be of type int, string given
#18 Error:Unknown named parameter $b
#19 [Undefined property: class@anonymous::$zz]null
#22 Error:Call to protected method class@anonymous::pm() from global scope
#24 11
#25 Error:Attempt to assign property "b" on null
#26 TypeError:class@anonymous::m(): Return value must be of type class@anonymous, stdClass returned
#27 TypeError:class@anonymous(): Argument #1 ($o) must be of type class@anonymous, stdClass given
#28 TypeError:{closure:{closure:Command line code:26}:26}(): Argument #1 ($o) must be of type stdClass, class@anonymous given
#29 TypeError:Cannot assign class@anonymous to property class@anonymous::$p of type int
#30 Error:Object of type class@anonymous is not callable
#31 [Creation of dynamic property class@anonymous::$q is deprecated]false"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn anonymous_class_name_prefix_and_trace() {
    let script = r##"namespace N;
set_error_handler(function($n,$s,$f,$l){ echo "[", str_replace("\0", '~', $s), "]"; return true; });
function sc($s){ return preg_replace('~\$[0-9a-f]+~', '$H', str_replace("\0", '~', preg_replace('~/[^ :]*/~', '', $s))); }
function t($l,$f){ echo "#$l "; try { $r = $f(); echo sc(is_string($r) ? $r : json_encode($r)), "\n"; } catch(\Throwable $e){ echo get_class($e),':',sc(preg_replace('/, called.*/','',$e->getMessage())),"\n"; } }
interface I { } interface J { }
class Base { function bm(int $x) {} }
t(1, function(){ $c = new class implements I, J { }; return get_class($c); });
t(2, function(){ $c = new class extends Base implements I { }; return get_class($c); });
t(3, function(){ $c = new class extends \ArrayObject { }; return get_class($c); });
t(4, function(){ $c = new class extends Base { }; $c->bm('x'); });
t(5, function(){ $c = new class extends Base { function own(int $x) {} }; $c->own('x'); });
t(6, function(){ $c = new class implements I { }; return $c->nope; });
t(7, function(){ $c = new class extends Base { }; return [(new \ReflectionClass($c))->isAnonymous(), (new \ReflectionClass(new Base))->isAnonymous(), $c instanceof Base, (new \ReflectionClass($c))->getShortName() === get_class($c)]; });
t(8, function(){ $c = new class implements \Countable { function count(): int { return 3; } }; return [count($c), get_class($c)]; });
t(9, function(){ $c = new class { }; return serialize([1, $c]); });
t(10, function(){ $c = new class extends Base { }; return var_export($c, true); });
t(11, function(){ $c = new class { public $p = 1; }; ob_start(); var_dump($c); print_r($c); return ob_get_clean(); });
t(12, function(){ $c = new class { function m() { throw new \RuntimeException('boom ' . static::class); } }; try { $c->m(); } catch (\Exception $e) { return $e->getMessage() . '|' . $e->getTraceAsString() . '|' . json_encode(array_column($e->getTrace(), 'class')); } });
t(13, function(){ $c = new class { }; return (string)$c; });
t(15, function(){ $c = new class { }; throw new \LogicException('mine ' . get_class($c)); });
t(16, function(){ $c = new class { function __call($n, $a) { return $n; } static function __callStatic($n, $a) { return $n; } }; return [$c->x(), $c::y()]; });
t(17, function(){ $c = new class { }; $d = clone $c; return [get_class($c) === get_class($d), $c == $d, $c instanceof $d]; });
t(18, function(){ $f = function(I $i) {}; $f(new class { }); });
t(19, function(){ $c = new class { public I $p; }; $c->p = new class { }; });
t(20, function(){ $c = new class { const C = 1; }; return [$c::C, constant(get_class($c) . '::C'), class_exists(get_class($c)), is_a($c, get_class($c))]; });
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"#1 N\I@anonymous~Command line code:7$H
#2 N\Base@anonymous~Command line code:8$H
#3 ArrayObject@anonymous~Command line code:9$H
#4 TypeError:N\Base::bm(): Argument #1 ($x) must be of type int, string given
#5 TypeError:N\Base@anonymous(): Argument #1 ($x) must be of type int, string given
#6 [Undefined property: N\I@anonymous::$nope]null
#7 [true,false,true,false]
#8 [3,"Countable@anonymous\u0000Command line code:14$H"]
#9 Exception:Serialization of 'class@anonymous' is not allowed
#10 \N\Base@anonymous~Command line code:16$H::__set_state(array(
))
#11 object(class@anonymous)#3 (1) {
  ["p"]=>
  int(1)
}
class@anonymous Object
(
    [p] => 1
)

#12 boom class@anonymous~Command line code:18$H|#0 Command line code(18): class@anonymous->m()
#1 Command line code(4): {closure:Command line code:18}()
#2 Command line code(18): N\t(12, Object(Closure))
#3 {main}|["class@anonymous\u0000Command line code:18$H"]
#13 Error:Object of class class@anonymous could not be converted to string
#15 LogicException:mine class@anonymous~Command line code:20$H
#16 ["x","y"]
#17 [true,true,true]
#18 TypeError:{closure:{closure:Command line code:23}:23}(): Argument #1 ($i) must be of type N\I, class@anonymous given
#19 TypeError:Cannot assign class@anonymous to property class@anonymous::$p of type N\I
#20 [1,1,true,true]"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}
