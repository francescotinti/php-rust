//! S-195 p.64 — iterators and generators that throw, `Generator::throw`, by-reference generators, `foreach` over a
//! non-iterable, and typed references handed to a typed by-reference parameter. Expected output = PHP 8.5.7 on the
//! same script. Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

#[test]
fn iter_method_throws_inside_foreach() {
    let script = r##"function thr($m='x'){ throw new LogicException($m); }
class IT implements Iterator { public $i=0; function __construct(public $a,public $on=''){}
 function current(): mixed { if($this->on=='current'&&$this->i==1) thr('cur'); return $this->a[$this->i]; }
 function key(): mixed { if($this->on=='key'&&$this->i==1) thr('key'); return $this->i; }
 function next(): void { if($this->on=='next'&&$this->i==0) thr('next'); $this->i++; }
 function rewind(): void { if($this->on=='rewind') thr('rew'); $this->i=0; }
 function valid(): bool { if($this->on=='valid'&&$this->i==1) thr('valid'); return $this->i<count($this->a); } }
class AG implements IteratorAggregate { function __construct(public $a,public $th=false){} function getIterator(): Iterator { if($this->th) throw new LogicException('gi'); return new ArrayIterator($this->a); } }
foreach (['current','next','valid','rewind','key'] as $on) {
  echo "$on: ";
  try { foreach (new IT([1,2], $on) as $k => $b) { echo "b$b "; } echo "done "; } catch (LogicException $e) { echo "C:", $e->getMessage(), " "; }
  echo "after\n";
}
echo "outer: ";
foreach ([7,8,9] as $v) { try { foreach (new IT([1,2], $v==8?'current':'') as $b) { echo "b$b "; } echo "v$v "; } catch (LogicException $e) { echo "C "; } }
echo "\nag: ";
foreach ([7,8,9] as $v) { try { foreach (new AG([1,2], $v==8) as $b) { echo "b$b "; } echo "v$v "; } catch (LogicException $e) { echo "C "; } }
echo "\nfn: ";
function f($v){ $o=''; try { foreach (new IT([1,2], $v==8?'next':'') as $b) { $o.="b$b"; } $o.="v$v"; } catch (LogicException $e) { $o.='C'; } return $o; }
echo f(7), f(8), f(9), "\n";
$g=(function(){ $x=@(yield 1); yield 2; })(); $g->current(); try { $g->throw(new LogicException('t')); } catch(LogicException $e){ echo 'L'; }
$g=(function(){ $x=(yield 1); yield 2; })(); $g->current(); try { $g->throw(new LogicException('t')); } catch(LogicException $e){ echo 'M'; }
function gk(){ yield print("k") => print("v"); }
foreach (gk() as $k => $v) {}
echo "\n";
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"current: b1 C:cur after
next: b1 C:next after
valid: b1 C:valid after
rewind: C:rew after
key: b1 C:key after
outer: b1 b2 v7 b1 C b1 b2 v9 
ag: b1 b2 v7 C b1 b2 v9 
fn: b1b2v7b1Cb1b2v9
LMkv"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn generator_throw() {
    let script = r##"function t($l,$f){ echo "#$l "; try { $r=$f(); echo json_encode($r); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(); } echo "\n"; }
function g5(){ try { yield 1; } catch (LogicException $e) { echo "in:", $e->getMessage(), " "; yield 9; } yield 10; }
function g6(){ try { yield 1; yield 2; } finally { echo "fin "; } }
function g7(){ try { $x = yield 1; echo "x=$x "; } catch (RuntimeException $e) { echo "no "; } yield 3; }
function inner(){ try { yield 'i1'; yield 'i2'; } catch (LogicException $e) { echo "ic "; yield 'i3'; return 'ir'; } }
function outer(){ $r = yield from inner(); echo "r=$r "; yield 'o1'; }
function inner2(){ yield 'j1'; yield 'j2'; }
function outer2(){ try { yield from inner2(); } catch (LogicException $e) { echo "oc "; yield 'o2'; } }
function inner3(){ try { yield 'k1'; } catch (LogicException $e) { echo "kc "; return 'kr'; } }
function outer3(){ $r = yield from inner3(); echo "r=$r "; yield 'o3'; yield 'o4'; }
function arr(){ try { yield from [1,2,3]; } catch (LogicException $e) { echo "ac "; yield 'a2'; } }
t(1, function(){ $g=g5(); $g->current(); $r=$g->throw(new LogicException('e')); return [$r, $g->key(), $g->valid(), $g->current()]; });
t(2, function(){ $g=g5(); $r=$g->throw(new LogicException('e')); return [$r, $g->valid()]; });
t(3, function(){ $g=g6(); $g->current(); try { $g->throw(new LogicException('e')); } catch (LogicException $e) { echo "out "; } return [$g->valid(), $g->current()]; });
t(4, function(){ $g=g7(); $g->current(); $g->throw(new LogicException('e')); });
t(5, function(){ $g=g7(); foreach ($g as $v) {} $g->throw(new LogicException('done')); });
t(6, function(){ $g=g5(); return $g->throw('str'); });
t(7, function(){ $g=outer(); $a=$g->current(); $b=$g->throw(new LogicException('e')); $g->next(); return [$a,$b,$g->current(),$g->key()]; });
t(8, function(){ $g=outer2(); $a=$g->current(); $b=$g->throw(new LogicException('e')); $g->next(); return [$a,$b,$g->valid()]; });
t(9, function(){ $g=outer3(); $a=$g->current(); $b=$g->throw(new LogicException('e')); $g->next(); return [$a,$b,$g->current()]; });
t(10, function(){ $g=arr(); $a=$g->current(); $b=$g->throw(new LogicException('e')); return [$a,$b,$g->key()]; });
t(11, function(){ $g=(function(){ $x=@(yield 1); yield 2; })(); $g->current(); try { $g->throw(new LogicException('t')); } catch(LogicException $e){ echo 'L'; } return $g->valid(); });
t(12, function(){ $g=(function(){ try { yield 1; } catch (Exception $e) { return 5; } })(); $g->current(); $r=$g->throw(new Exception('q')); return [$r, $g->valid(), $g->getReturn()]; });
t(13, function(){ $g=(function() use (&$g){ try { yield 1; } catch (Exception $e) { $g->throw(new Exception('re')); } })(); $g->current(); $g->throw(new Exception('q')); });
t(14, function(){ $m='throw'; $g=g5(); $g->current(); return [$g->$m(new LogicException('f')), method_exists($g,'throw'), is_callable([$g,'throw']), call_user_func([$g,'throw'], new LogicException('h'))]; });
t(15, function(){ $g=g5(); $g->current(); foreach ([1] as $x) { try { foreach ($g as $v) { $g->throw(new RuntimeException('rt')); } } catch (RuntimeException $e) { echo "c "; } } return $g->valid(); });
t(16, function(){ $g=g6(); $g->current(); $e=new LogicException('line'); try { $g->throw($e); } catch (LogicException $x) { return [$x===$e, $x->getLine()]; } });
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"#1 in:e [9,1,true,9]
#2 in:e [9,true]
#3 fin out [false,null]
#4 LogicException:e
#5 x= LogicException:done
#6 TypeError:Generator::throw(): Argument #1 ($exception) must be of type Throwable, string given
#7 ic r=ir ["i1","i3","o1",0]
#8 oc ["j1","o2",false]
#9 kc r=kr ["k1","o3","o4"]
#10 ac [1,"a2",0]
#11 Lfalse
#12 [null,false,5]
#13 Error:Cannot resume an already running generator
#14 in:f LogicException:h
#15 c false
#16 fin [true,27]"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn generator_methods_as_callables() {
    let script = r##"function g(){ $x = yield 1; yield 2; return 3; }
$g = g();
foreach (['current','key','next','valid','rewind','send','throw','getReturn','nope'] as $m) echo $m, ':', json_encode([method_exists($g,$m), is_callable([$g,$m]), method_exists('Generator',$m)]), ' ';
echo "\n", json_encode([call_user_func([$g,'current']), call_user_func_array([$g,'send'], ['v']), is_callable(['Generator','current']), is_callable('Generator::current')]), "\n";
$c = [$g, 'valid']; var_dump($c());
var_dump(array_map([g(), 'send'], [1]));
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"current:[true,true,true] key:[true,true,true] next:[true,true,true] valid:[true,true,true] rewind:[true,true,true] send:[true,true,true] throw:[true,true,true] getReturn:[true,true,true] nope:[false,false,false] 
[1,2,false,false]
bool(true)
array(1) {
  [0]=>
  int(2)
}"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn by_reference_generators() {
    let script = r##"set_error_handler(function($n,$s,$f,$l){ echo "[$s@$l]"; return true; });
function t($l,$f){ echo "#$l "; try { $r=$f(); echo json_encode($r); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(); } echo "\n"; }
function &gr(){ $x = 1; yield $x; echo "x=$x "; $a = ['k'=>1]; yield 'kk' => $a['k']; echo "a=", json_encode($a), " "; yield $und; echo "und=", json_encode($und), " "; yield 5; }
function gv(){ $x = 1; yield $x; echo "x=$x "; }
function arr(){ return [1,2,3]; }
class P { public $a = 1; public $b = 2; }
class It implements IteratorAggregate { function getIterator(): Iterator { return new ArrayIterator([1,2]); } }
t(1, function(){ foreach (gr() as $k => &$v) { $v = 7; } return [$k, $v]; });
t(2, function(){ $g = gr(); foreach ($g as $k => &$v) { $v = 8; } return $k; });
t(3, function(){ foreach (gv() as &$v) { $v = 7; } return 1; });
t(4, function(){ $g = gv(); foreach ($g as &$v) { $v = 7; } return 1; });
t(5, function(){ foreach (arr() as $k => &$v) { $v *= 2; } return [$k, $v]; });
t(6, function(){ foreach ([1,2,3] as &$v) { $v *= 2; } return $v; });
t(7, function(){ $o = new P; foreach ((fn() => $o)() as $k => &$v) { $v *= 10; } return [$o->a, $o->b]; });
t(8, function(){ $n = null; foreach ($n as &$v) {} return 1; });
t(9, function(){ foreach (null as &$v) {} return 1; });
t(10, function(){ $s = 'str'; foreach ($s as &$v) {} return $s; });
t(11, function(){ $i = new ArrayIterator([1,2]); foreach ($i as &$v) {} return 1; });
t(12, function(){ foreach (new ArrayIterator([1,2]) as &$v) {} return 1; });
t(13, function(){ $i = new It; foreach ($i as &$v) {} return 1; });
t(14, function(){ $g = gr(); $a = $g->current(); $a = 9; $g->next(); return [$g->key(), $g->current()]; });
t(15, function(){ $g = gr(); $r = &$g->current(); return 1; });
t(16, function(){ $g = (function &(){ $x = 1; $y = yield $x; echo "x=$x y=$y "; })(); foreach ($g as &$v) { $v = 4; } return 1; });
t(17, function(){ $g = gr(); foreach ($g as $v) { $v = 3; } return 1; });
t(18, function(){ function &g18(){ yield 1; yield strtoupper('a'); } foreach (g18() as &$v) { echo $v; } return 1; });
t(19, function(){ function &g19(){ static $s = [1,2]; foreach ($s as &$e) yield $e; return $s; } $g = g19(); foreach ($g as &$v) { $v *= 3; } return $g->getReturn(); });
class Q { public $p = [1,2]; function &it(){ foreach ($this->p as $k => &$v) yield $k => $v; } }
t(21, function(){ $q = new Q; foreach ($q->it() as &$v) { $v += 10; } return $q->p; });
t(22, function(){ $a = [1,2]; $f = function &() use (&$a) { foreach ($a as &$v) yield $v; }; foreach ($f() as &$w) { $w = 0; } return $a; });
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"#1 x=7 a={"k":7} und=7 [Only variable references should be yielded by reference@3][2,7]
#2 x=8 a={"k":8} und=8 [Only variable references should be yielded by reference@3]2
#3 Exception:You can only iterate a generator by-reference if it declared that it yields by-reference
#4 Exception:You can only iterate a generator by-reference if it declared that it yields by-reference
#5 [2,6]
#6 6
#7 [10,20]
#8 [foreach() argument must be of type array|object, null given@15]1
#9 [foreach() argument must be of type array|object, null given@16]1
#10 [foreach() argument must be of type array|object, string given@17]"str"
#11 1
#12 1
#13 1
#14 x=1 ["kk",1]
#15 [Only variables should be assigned by reference@22]1
#16 x=4 y= 1
#17 x=1 a={"k":1} und=null [Only variable references should be yielded by reference@3]1
#18 [Only variable references should be yielded by reference@25]1[Only variable references should be yielded by reference@25]A1
#19 [3,6]
#21 [11,12]
#22 [0,0]"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn by_reference_foreach_over_temporaries() {
    let script = r##"set_error_handler(function($n,$s,$f,$l){ echo "[$s@$l]"; return true; });
function t($l,$f){ echo "#$l "; try { $r=$f(); echo json_encode($r); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(); } echo "\n"; }
function arr(){ return ['a'=>1,'b'=>[1,2],'c'=>3]; }
function &rarr(){ static $s = [1,2,3]; return $s; }
class D { public $n; function __construct($n){ $this->n=$n; echo "[c$n]"; } function __destruct(){ echo "[d{$this->n}]"; } }
class P { public $a = 1; protected $b = 2; private $c = 3; public $d = [1]; function all(){ foreach ($this as $k => &$v) { if (is_int($v)) $v++; } return get_object_vars($this); } }
t(1, function(){ $o=[]; foreach (arr() as $k => &$v) { $o[$k] = $v; if ($k === 'a') $v = 9; } return [$o, $v]; });
t(2, function(){ foreach (arr()['b'] as &$v) { $v *= 2; } return $v; });
t(3, function(){ $o=''; foreach ([1,2,3] as &$v) { if ($v == 2) continue; $o .= $v; if ($v == 3) break; } return $o; });
t(4, function(){ $o=''; foreach ([[1,2],[3,4]] as &$row) { foreach ($row as &$c) { $c *= 2; } $o .= json_encode($row); } return $o; });
t(6, function(){ $x = [1,2]; foreach ($x + [5=>6] as $k => &$v) { $v = 0; } return $x; });
t(7, function(){ foreach ([new D(1), new D(2)] as &$d) { echo "<{$d->n}>"; } echo "|"; unset($d); echo "end"; return 1; });
t(8, function(){ $f = fn() => [new D(3)]; foreach ($f() as &$d) { echo "<in>"; } echo "|after"; return 1; });
t(9, function(){ try { foreach ([1,2,3] as &$v) { if ($v == 2) throw new Exception('x'); } } catch (Exception $e) { echo "c"; } foreach ([7,8] as &$w) {} return [$v, $w]; });
t(10, function(){ $o = new P; foreach ((function() use ($o) { return $o; })() as $k => &$v) { if (is_int($v)) $v += 100; } return [get_object_vars($o), (new P)->all()]; });
t(11, function(){ foreach ((object)['x'=>1,'y'=>2] as $k => &$v) { $v = $k; } return $v; });
t(12, function(){ $a = ['p'=>[1,2]]; foreach ($a['p'] as &$v) { $v = 0; } return $a; });
t(13, function(){ $o = new stdClass; $o->l = [1,2]; foreach ($o->l as &$v) { $v = 5; } return $o->l; });
t(14, function(){ foreach (true ? [1,2] : [] as &$v) { $v++; } return $v; });
t(15, function(){ $g = (function(){ yield 1; })(); try { foreach ($g as &$v) {} } catch (Exception $e) { return $e->getMessage(); } });
t(16, function(){ foreach ('abc' as &$v) {} foreach (12 as $k => &$v) {} return 1; });
t(17, function(){ $r = []; foreach ([3,1,2] as $i => &$v) { $r[] = &$v; } unset($v); $r[0] = 'z'; return $r; });
t(18, function(){ function gg(){ foreach ([1,2] as &$v) { yield $v; } } return iterator_to_array(gg()); });
t(19, function(){ $n = 0; foreach ([1,2,3] as &$v) { foreach ([10,20] as &$w) { $n += $v * $w; if ($w == 10) continue 2; } } return $n; });
t(20, function(){ foreach ([1,2] as &$v): $v = 3; endforeach; return isset($v) ? $v : 'unset'; });
echo "done\n";
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"#1 [{"a":1,"b":[1,2],"c":3},3]
#2 4
#3 "13"
#4 "[2,4][6,8]"
#6 [1,2]
#7 [c1][c2]<1><2>[d1]|[d2]end1
#8 [c3]<in>|after[d3]1
#9 c[2,8]
#10 [{"a":101,"d":[1]},{"a":2,"b":3,"c":4,"d":[1]}]
#11 "y"
#12 {"p":[0,0]}
#13 [5,5]
#14 3
#15 "You can only iterate a generator by-reference if it declared that it yields by-reference"
#16 [foreach() argument must be of type array|object, string given@21][foreach() argument must be of type array|object, int given@21]1
#17 ["z",1,2]
#18 [1,2]
#19 60
#20 3
done"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn foreach_over_a_non_iterable_warns() {
    let script = r##"echo "fe";
foreach (null as $v) {}
$s = 'x'; foreach ($s as $k => $v) {}
foreach (5 as $v) {}
foreach (1.5 as $v) {}
foreach (true as $v) {}
function f(){ return false; }
foreach (f() as $v) { echo "no"; }
foreach ($undef as $v) {}
$n = null; foreach ($n as &$v) {}
foreach ($undef2 as &$v) {}
var_dump($undef2 ?? 'unset');
foreach ($a['x'] as &$v) {}
var_dump($a ?? 'unset');
echo "done\n";
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"fe
Warning: foreach() argument must be of type array|object, null given in Command line code on line 2

Warning: foreach() argument must be of type array|object, string given in Command line code on line 3

Warning: foreach() argument must be of type array|object, int given in Command line code on line 4

Warning: foreach() argument must be of type array|object, float given in Command line code on line 5

Warning: foreach() argument must be of type array|object, true given in Command line code on line 6

Warning: foreach() argument must be of type array|object, false given in Command line code on line 8

Warning: Undefined variable $undef in Command line code on line 9

Warning: foreach() argument must be of type array|object, null given in Command line code on line 9

Warning: foreach() argument must be of type array|object, null given in Command line code on line 10

Warning: Undefined variable $undef2 in Command line code on line 11

Warning: foreach() argument must be of type array|object, null given in Command line code on line 11
string(5) "unset"

Warning: foreach() argument must be of type array|object, null given in Command line code on line 13
array(1) {
  ["x"]=>
  NULL
}
done"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn a_generator_past_its_first_yield_cannot_be_rewound() {
    let script = r##"function t($l,$f){ echo "#$l "; try { $r=$f(); echo json_encode($r); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(); } echo "\n"; }
function g(){ yield 1; yield 2; yield 3; }
function e(){ return; yield; }
function one(){ yield 1; }
t(1, function(){ $g=g(); $o=[]; foreach ($g as $v) { $o[]=$v; } foreach ($g as $v) { $o[]='again'; } return $o; });
t(2, function(){ $g=g(); $g->current(); $o=[]; foreach ($g as $v) { $o[]=$v; } return $o; });
t(3, function(){ $g=g(); $g->next(); $o=[]; foreach ($g as $v) { $o[]=$v; } return $o; });
t(4, function(){ $g=g(); foreach ($g as $v) { break; } $o=[]; foreach ($g as $v) { $o[]=$v; } return $o; });
t(5, function(){ $g=g(); foreach ($g as $v) { if ($v==2) break; } $o=[]; foreach ($g as $v) { $o[]=$v; } return $o; });
t(6, function(){ $g=e(); $o=[]; foreach ($g as $v) { $o[]=$v; } foreach ($g as $v) { $o[]=$v; } return $o; });
t(7, function(){ $g=one(); foreach ($g as $v) {} $g->rewind(); return 'ok'; });
t(8, function(){ $g=one(); foreach ($g as $v) {} return iterator_to_array($g); });
t(9, function(){ $g=g(); $g->send('x'); return iterator_to_array($g); });
t(10, function(){ $g=g(); $g->current(); $g->rewind(); $g->next(); $g->rewind(); return 1; });
t(11, function(){ $g=g(); $g->next(); return [...$g]; });
t(12, function(){ $g=g(); $g->next(); function d(){ yield from func_get_args()[0]; } return iterator_to_array((function() use ($g){ yield from $g; })(), false); });
t(13, function(){ $g=one(); $g->next(); return [$g->valid(), iterator_to_array($g)]; });
t(14, function(){ $g=g(); $g->next(); return array_map(fn($x)=>$x, iterator_to_array($g)); });
t(15, function(){ $g=one(); $g->next(); foreach ($g as $v) {} return 1; });
t(16, function(){ $g=g(); $g->next(); $i = new IteratorIterator($g); $i->rewind(); return 1; });
function k1(){ try { yield $k => f1(); } catch (ErrorException $e) { return 'c'; } }
function f1(){ echo "[f1]"; return 1; }
set_error_handler(function($n,$s,$f,$l){ throw new ErrorException($s,0,$n,$f,$l); });
function k2(){ try { yield $k => $v; } catch (ErrorException $e) { return 'c'; } }
function k3(){ try { yield $k => 1; } catch (ErrorException $e) { return 'c'; } }
function k4(){ try { yield $k => $v . 'x'; } catch (ErrorException $e) { return 'c'; } }
foreach (['k1','k2','k3','k4'] as $fn) t($fn, function() use ($fn){ $g=$fn(); $o=[]; foreach ($g as $kk=>$vv) { $o[]=[$kk,$vv]; } $o[]=$g->getReturn(); return $o; });
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"#1 Exception:Cannot traverse an already closed generator
#2 [1,2,3]
#3 Exception:Cannot rewind a generator that was already run
#4 [1,2,3]
#5 Exception:Cannot rewind a generator that was already run
#6 Exception:Cannot traverse an already closed generator
#7 Exception:Cannot rewind a generator that was already run
#8 Exception:Cannot traverse an already closed generator
#9 Exception:Cannot rewind a generator that was already run
#10 Exception:Cannot rewind a generator that was already run
#11 Exception:Cannot rewind a generator that was already run
#12 [2,3]
#13 Exception:Cannot traverse an already closed generator
#14 Exception:Cannot rewind a generator that was already run
#15 Exception:Cannot traverse an already closed generator
#16 Exception:Cannot rewind a generator that was already run
#k1 [f1]ErrorException:Undefined variable $k
#k2 ErrorException:Undefined variable $v
#k3 ErrorException:Undefined variable $k
#k4 ["c"]"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn a_typed_reference_is_never_converted_for_a_by_reference_parameter() {
    let script = r##"class A { public mixed $m = 1; public $u = 1; public int $i = 1; public ?int $n = 1; }
function fs(float|string &$x){ return $x; }
function t($l,$f){ echo "#$l "; try { echo json_encode($f()); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(); } echo "\n"; }
foreach (['m','u','i','n'] as $p) {
  t("d$p", function() use ($p){ $o=new A; $r=fs($o->$p); return [$r,$o->$p]; });
  t("r$p", function() use ($p){ $o=new A; $q=&$o->$p; $r=fs($q); return [$r,$o->$p]; });
  t("u$p", function() use ($p){ $o=new A; $q=&$o->$p; unset($q); $r=fs($o->$p); return [$r,$o->$p]; });
}
t('s', function(){ $o=new A; $r=fs($o->m); return [$r, $o->m]; });
t('loc', function(){ $x=1; $y=&$x; return [fs($x), $x]; });
t('arr', function(){ $o=new A; $a=[&$o->m]; return [fs($a[0]), $o->m]; });
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"#dm TypeError:fs(): Argument #1 ($x) must be of type string|float, int given, called in Command line code on line 5
#rm TypeError:fs(): Argument #1 ($x) must be of type string|float, int given, called in Command line code on line 6
#um TypeError:fs(): Argument #1 ($x) must be of type string|float, int given, called in Command line code on line 7
#du [1,1]
#ru [1,1]
#uu [1,1]
#di TypeError:fs(): Argument #1 ($x) must be of type string|float, int given, called in Command line code on line 5
#ri TypeError:fs(): Argument #1 ($x) must be of type string|float, int given, called in Command line code on line 6
#ui TypeError:fs(): Argument #1 ($x) must be of type string|float, int given, called in Command line code on line 7
#dn TypeError:fs(): Argument #1 ($x) must be of type string|float, int given, called in Command line code on line 5
#rn TypeError:fs(): Argument #1 ($x) must be of type string|float, int given, called in Command line code on line 6
#un TypeError:fs(): Argument #1 ($x) must be of type string|float, int given, called in Command line code on line 7
#s TypeError:fs(): Argument #1 ($x) must be of type string|float, int given, called in Command line code on line 9
#loc [1,1]
#arr TypeError:fs(): Argument #1 ($x) must be of type string|float, int given, called in Command line code on line 11"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}
