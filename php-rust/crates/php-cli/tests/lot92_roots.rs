//! S-195, lot 92: the autoloader registry keeps callables resolved the way Zend does, the default autoloader exists,
//! and three class-A roots of reflection. Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn autoload_static_method_forms_are_one_autoloader() {
    check(
        r#"function t($n, $f) { try { echo "$n: "; $r = $f(); echo json_encode($r), "\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } @spl_autoload_unregister('spl_autoload_call'); } class L { static function s($c) { echo "[s $c]"; } function m($c) { echo "[m $c]"; } function __invoke($c) { echo "[inv $c]"; } static function reg() { spl_autoload_register(['self', 's']); spl_autoload_register('self::s'); return spl_autoload_functions(); } } class L2 extends L { static function reg2() { spl_autoload_register(['parent', 's']); spl_autoload_register(['static', 's']); return spl_autoload_functions(); } } $show = fn() => array_map(fn($x) => is_array($x) ? [is_object($x[0]) ? 'obj:' . get_class($x[0]) : $x[0], $x[1]] : (is_object($x) ? 'obj:' . get_class($x) : $x), spl_autoload_functions()); t('str static', function () use ($show) { spl_autoload_register('L::s'); return $show(); }); t('arr static', function () use ($show) { spl_autoload_register(['L', 's']); spl_autoload_register('L::s'); spl_autoload_register('l::S'); return $show(); }); t('obj static', function () use ($show) { $o = new L; spl_autoload_register([$o, 's']); spl_autoload_register(['L', 's']); return $show(); }); t('obj method', function () use ($show) { $o = new L; $o2 = new L; spl_autoload_register([$o, 'm']); spl_autoload_register([$o, 'm']); spl_autoload_register([$o2, 'm']); return $show(); }); t('self', function () use ($show) { L::reg(); return $show(); }); t('parent/static', function () use ($show) { L2::reg2(); return $show(); }); t('unreg static forms', function () use ($show) { spl_autoload_register('L::s'); return [spl_autoload_unregister(['L', 's']), $show()]; }); t('unreg obj static', function () use ($show) { spl_autoload_register(['L', 's']); return [spl_autoload_unregister([new L, 's']), $show()]; }); t('bad', function () { spl_autoload_register('nope_fn'); }); t('bad2', function () { spl_autoload_register(['L', 'nope']); }); t('nonstatic by class', function () use ($show) { spl_autoload_register(['L', 'm']); return $show(); }); t('prepend', function () use ($show) { spl_autoload_register('L::s'); spl_autoload_register(function ($c) {}, true, true); spl_autoload_register(['L', 's'], true, true); return array_map(fn($x) => is_array($x) ? 'arr' : (is_object($x) ? 'clo' : $x), spl_autoload_functions()); }); t('called once', function () { $o = new L; spl_autoload_register([$o, 's']); spl_autoload_register(['L', 's']); spl_autoload_register('L::s'); class_exists('Nope1'); return 0; });"#,
        r#"str static: [["L","s"]]
arr static: [["L","s"]]
obj static: [["L","s"]]
obj method: [["obj:L","m"],["obj:L","m"]]
self: 
Deprecated: Use of "self" in callables is deprecated in Command line code on line 1

Deprecated: Use of "self" in callables is deprecated in Command line code on line 1
[["L","s"]]
parent/static: 
Deprecated: Use of "parent" in callables is deprecated in Command line code on line 1

Deprecated: Use of "static" in callables is deprecated in Command line code on line 1
[["L","s"],["L2","s"]]
unreg static forms: [true,[]]
unreg obj static: [true,[]]
bad: TypeError: spl_autoload_register(): Argument #1 ($callback) must be a valid callback or null, function "nope_fn" not found or invalid function name
bad2: TypeError: spl_autoload_register(): Argument #1 ($callback) must be a valid callback or null, class L does not have a method "nope"
nonstatic by class: TypeError: spl_autoload_register(): Argument #1 ($callback) must be a valid callback or null, non-static method L::m() cannot be called statically
prepend: ["clo","arr"]
called once: [s Nope1]0"#,
        0,
    );
}

#[test]
fn autoload_registry_keeps_declared_names() {
    check(
        r#"function t($n, $f) { try { echo "$n: "; $r = $f(); echo json_encode($r), "\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } @spl_autoload_unregister('spl_autoload_call'); } $show = fn() => array_map(fn($x) => is_array($x) ? [is_object($x[0]) ? 'obj:' . get_class($x[0]) : $x[0], $x[1]] : (is_object($x) ? 'obj:' . get_class($x) : $x), spl_autoload_functions()); class ClassLoader { public $n = 0; function loadClass($c) { $this->n++; echo "[load $c]"; } function register($prepend = false) { spl_autoload_register([$this, 'loadClass'], true, $prepend); } function unregister() { spl_autoload_unregister([$this, 'loadClass']); } } class Base { static function sm($c) { echo "[", static::class, " sm $c]"; } private static function priv($c) { echo "[priv $c]"; } static function regPriv() { spl_autoload_register([self::class, 'priv']); spl_autoload_register('Base::priv'); } static function regStatic() { spl_autoload_register([static::class, 'sm']); spl_autoload_register(static::sm(...)); } } class Kid extends Base {} trait T1 { static function ts($c) { echo "[ts $c]"; } } class UT { use T1; } enum En { case A; static function es($c) { echo "[es $c]"; } } function plain($c) { echo "[plain $c]"; } t('composer', function () use ($show) { $a = new ClassLoader; $b = new ClassLoader; $a->register(); $b->register(true); $a->register(); class_exists('X1'); $r = $show(); $b->unregister(); class_exists('X2'); return [$r, $a->n, $b->n, count(spl_autoload_functions())]; }); t('composer case', function () use ($show) { $a = new ClassLoader; spl_autoload_register([$a, 'LOADCLASS']); spl_autoload_register([$a, 'loadClass']); return [$show(), spl_autoload_unregister([$a, 'LoadClass'])]; }); t('inherit', function () use ($show) { spl_autoload_register('Kid::sm'); spl_autoload_register(['Base', 'sm']); spl_autoload_register([new Kid, 'SM']); class_exists('X3'); return $show(); }); t('trait', function () use ($show) { spl_autoload_register('UT::ts'); spl_autoload_register(['ut', 'TS']); class_exists('X6'); return $show(); }); t('enum', function () use ($show) { spl_autoload_register('En::es'); spl_autoload_register([En::A, 'es']); class_exists('X7'); return array_map(fn($x) => $x[0] instanceof UnitEnum ? 'case' : $x, spl_autoload_functions()); }); t('plain case', function () use ($show) { spl_autoload_register('plain'); spl_autoload_register('PLAIN'); spl_autoload_register('\\plain'); class_exists('X8'); return [$show(), spl_autoload_unregister('Plain'), $show()]; }); t('missing class', function () { spl_autoload_register('Nope9::m'); }); t('leading slash', function () use ($show) { spl_autoload_register('\\Base::sm'); spl_autoload_register(['\\Base', 'sm']); return $show(); }); t('unregister in walk', function () use ($show) { spl_autoload_register(function ($c) { echo "[a $c]"; spl_autoload_unregister('Base::sm'); }); spl_autoload_register(['Base', 'sm']); spl_autoload_register('plain'); class_exists('X10'); return $show(); }); t('register in walk', function () use ($show) { spl_autoload_register(function ($c) { echo "[a $c]"; spl_autoload_register('Base::sm'); spl_autoload_register(['Base', 'sm']); }); class_exists('X11'); return $show(); }); t('named', function () use ($show) { spl_autoload_register(prepend: true, callback: 'plain'); spl_autoload_register(callback: 'Base::sm', prepend: true); return $show(); });"#,
        r#"composer: [load X1][load X1][load X2][[["obj:ClassLoader","loadClass"],["obj:ClassLoader","loadClass"]],2,1,1]
composer case: [[["obj:ClassLoader","loadClass"]],true]
inherit: [Kid sm X3][Base sm X3][["Kid","sm"],["Base","sm"]]
trait: [ts X6][["UT","ts"]]
enum: [es X7][["En","es"]]
plain case: [plain X8][["plain"],true,[]]
missing class: TypeError: spl_autoload_register(): Argument #1 ($callback) must be a valid callback or null, class "Nope9" not found
leading slash: [["Base","sm"]]
unregister in walk: [a X10][plain X10]["obj:Closure","plain"]
register in walk: [a X11][Base sm X11]["obj:Closure",["Base","sm"]]
named: [["Base","sm"],"plain"]"#,
        0,
    );
}

#[test]
fn autoload_invokable_object_is_one_autoloader() {
    check(
        r#"function t($n, $f) { try { echo "$n: "; $r = $f(); echo json_encode($r), "\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } @spl_autoload_unregister('spl_autoload_call'); } class L { static function s($c) { echo "[s $c]"; } function m($c) { echo "[m $c]"; } function __invoke($c) { echo "[inv $c]"; } static function reg() { spl_autoload_register(['self', 's']); spl_autoload_register('self::s'); return spl_autoload_functions(); } } class L2 extends L { static function reg2() { spl_autoload_register(['parent', 's']); spl_autoload_register(['static', 's']); return spl_autoload_functions(); } } $show = fn() => array_map(fn($x) => is_array($x) ? [is_object($x[0]) ? 'obj:' . get_class($x[0]) : $x[0], $x[1]] : (is_object($x) ? 'obj:' . get_class($x) : $x), spl_autoload_functions()); t('invokable', function () use ($show) { $o = new L; spl_autoload_register($o); spl_autoload_register($o); $r = $show(); $u = spl_autoload_unregister($o); return [$r, $u, $show()]; }); t('closure', function () use ($show) { $c = function ($x) {}; spl_autoload_register($c); spl_autoload_register($c); return [count(spl_autoload_functions()), spl_autoload_unregister($c), count(spl_autoload_functions())]; }); t('fcc', function () use ($show) { spl_autoload_register(L::s(...)); spl_autoload_register(L::s(...)); return [count(spl_autoload_functions()), spl_autoload_unregister(L::s(...))]; }); t('invokable called', function () { $o = new class { function __invoke($c) { echo "[inv $c]"; } }; spl_autoload_register($o); spl_autoload_register([$o, '__invoke']); class_exists('X13'); return count(spl_autoload_functions()); });"#,
        r#"invokable: [["obj:L"],true,[]]
closure: [1,true,0]
fcc: [2,false]
invokable called: [inv X13][inv X13]2"#,
        0,
    );
}

#[test]
fn autoload_default_loader_is_registered_without_a_callback() {
    check(
        r#"function t($n, $f) { try { echo "$n: "; $r = $f(); echo json_encode($r), "\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } @spl_autoload_unregister('spl_autoload_call'); } class L { static function s($c) { echo "[s $c]"; } function m($c) { echo "[m $c]"; } function __invoke($c) { echo "[inv $c]"; } static function reg() { spl_autoload_register(['self', 's']); spl_autoload_register('self::s'); return spl_autoload_functions(); } } class L2 extends L { static function reg2() { spl_autoload_register(['parent', 's']); spl_autoload_register(['static', 's']); return spl_autoload_functions(); } } $show = fn() => array_map(fn($x) => is_array($x) ? [is_object($x[0]) ? 'obj:' . get_class($x[0]) : $x[0], $x[1]] : (is_object($x) ? 'obj:' . get_class($x) : $x), spl_autoload_functions()); t('noarg', function () use ($show) { spl_autoload_register(); spl_autoload_register(); return $show(); }); t('null', function () use ($show) { spl_autoload_register(null); return $show(); }); t('spl_autoload fn', function () { return [function_exists('spl_autoload'), function_exists('spl_autoload_extensions'), spl_autoload_extensions()]; }); t('default loader', function () use ($show) { spl_autoload_register(); spl_autoload_register(null, true, true); spl_autoload_register('spl_autoload'); spl_autoload_register('SPL_AUTOLOAD'); class_exists('NoSuchClassAnywhere'); return [$show(), spl_autoload_unregister('spl_autoload'), $show()]; }); t('extensions', function () { $a = spl_autoload_extensions(); $b = spl_autoload_extensions('.x'); $c = spl_autoload_extensions(); spl_autoload_extensions('.inc,.php'); return [$a, $b, $c]; }); t('default finds', function () { $d = sys_get_temp_dir() . '/al92_' . getmypid(); mkdir($d . '/ns', 0777, true); file_put_contents($d . '/found92.php', '<?php class Found92 { const F = __FILE__; }'); file_put_contents($d . '/ns/inner92.inc', '<?php namespace Ns; interface Inner92 {}'); $old = set_include_path($d); spl_autoload_register(); $r = [class_exists('Found92'), basename(Found92::F), interface_exists('Ns\\Inner92'), class_exists('Missing92')]; spl_autoload('found92'); set_include_path($old); unlink($d . '/found92.php'); unlink($d . '/ns/inner92.inc'); rmdir($d . '/ns'); rmdir($d); return $r; });"#,
        r#"noarg: ["spl_autoload"]
null: ["spl_autoload"]
spl_autoload fn: [true,true,".inc,.php"]
default loader: [["spl_autoload"],true,[]]
extensions: [".inc,.php",".x",".x"]
default finds: [true,"found92.php",true,false]"#,
        0,
    );
}

#[test]
fn autoload_dispatcher_is_not_an_autoloader() {
    check(
        r#"function t($n, $f) { try { echo "$n: "; $r = $f(); echo json_encode($r), "\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } @spl_autoload_unregister('spl_autoload_call'); } class L { static function s($c) { echo "[s $c]"; } function m($c) { echo "[m $c]"; } function __invoke($c) { echo "[inv $c]"; } static function reg() { spl_autoload_register(['self', 's']); spl_autoload_register('self::s'); return spl_autoload_functions(); } } class L2 extends L { static function reg2() { spl_autoload_register(['parent', 's']); spl_autoload_register(['static', 's']); return spl_autoload_functions(); } } $show = fn() => array_map(fn($x) => is_array($x) ? [is_object($x[0]) ? 'obj:' . get_class($x[0]) : $x[0], $x[1]] : (is_object($x) ? 'obj:' . get_class($x) : $x), spl_autoload_functions()); t('call', function () { spl_autoload_register('spl_autoload_call'); }); t('unreg call', function () use ($show) { spl_autoload_register(function ($c) {}); $r = @spl_autoload_unregister('spl_autoload_call'); return [$r, $show()]; }); t('unreg call empty', function () { return @spl_autoload_unregister('spl_autoload_call'); }); t('unreg missing', function () { return spl_autoload_unregister('strlen'); }); t('flush in walk', function () use ($show) { spl_autoload_register(function ($c) { echo "[a $c]"; @spl_autoload_unregister('spl_autoload_call'); }); spl_autoload_register('plain'); class_exists('X12'); return $show(); });"#,
        r#"call: ValueError: spl_autoload_register(): Argument #1 ($callback) must not be the spl_autoload_call() function
unreg call: [true,[]]
unreg call empty: true
unreg missing: false
flush in walk: TypeError: spl_autoload_register(): Argument #1 ($callback) must be a valid callback or null, function "plain" not found or invalid function name"#,
        0,
    );
}

#[test]
fn autoload_do_throw_false_is_ignored_under_a_notice() {
    check(
        r#"function t($n, $f) { try { echo "$n: "; $r = $f(); echo json_encode($r), "\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } @spl_autoload_unregister('spl_autoload_call'); } class L { static function s($c) { echo "[s $c]"; } function m($c) { echo "[m $c]"; } function __invoke($c) { echo "[inv $c]"; } static function reg() { spl_autoload_register(['self', 's']); spl_autoload_register('self::s'); return spl_autoload_functions(); } } class L2 extends L { static function reg2() { spl_autoload_register(['parent', 's']); spl_autoload_register(['static', 's']); return spl_autoload_functions(); } } $show = fn() => array_map(fn($x) => is_array($x) ? [is_object($x[0]) ? 'obj:' . get_class($x[0]) : $x[0], $x[1]] : (is_object($x) ? 'obj:' . get_class($x) : $x), spl_autoload_functions()); t('throw true', function () { spl_autoload_register('plain', true); return count(spl_autoload_functions()); }); t('do_throw 0', function () { set_error_handler(function ($n, $s) { echo "[$n $s]"; return true; }); spl_autoload_register('plain', 0); restore_error_handler(); return 1; }); set_error_handler(function ($n, $s) { echo "[$n $s]"; return true; }); t('false', function () { spl_autoload_register(function ($c) {}, false); return count(spl_autoload_functions()); });"#,
        r#"throw true: TypeError: spl_autoload_register(): Argument #1 ($callback) must be a valid callback or null, function "plain" not found or invalid function name
do_throw 0: TypeError: spl_autoload_register(): Argument #1 ($callback) must be a valid callback or null, function "plain" not found or invalid function name
[8192 spl_autoload_unregister(): Using spl_autoload_call() as a callback for spl_autoload_unregister() is deprecated, to remove all registered autoloaders, call spl_autoload_unregister() for all values returned from spl_autoload_functions()]false: [8 spl_autoload_register(): Argument #2 ($do_throw) has been ignored, spl_autoload_register() will always throw]1
[8192 spl_autoload_unregister(): Using spl_autoload_call() as a callback for spl_autoload_unregister() is deprecated, to remove all registered autoloaders, call spl_autoload_unregister() for all values returned from spl_autoload_functions()]"#,
        0,
    );
}

#[test]
fn reflection_hides_private_constants_of_an_ancestor() {
    check(
        r#"class A { private const PC = 1; protected const QC = 2; const RC = 3; const LIST = [self::PC => 'x']; } class B extends A { private const BC = 4; } class C extends B {} foreach (['A', 'B', 'C'] as $c) { $r = new ReflectionClass($c); echo "$c ", json_encode($r->getConstants()), " ", implode(',', array_map(fn($x) => $x->class . '::' . $x->name, $r->getReflectionConstants())), " ", (int)$r->hasConstant('PC'), (int)$r->hasConstant('BC'), (int)$r->hasConstant('QC'), " ", json_encode(@$r->getConstant('PC')), " ", json_encode($r->getConstants(ReflectionClassConstant::IS_PRIVATE)), " ", json_encode($r->getReflectionConstant('PC') === false), "\n"; } echo json_encode((new ReflectionObject(new C))->getConstants()), "\n";"#,
        r#"A {"PC":1,"QC":2,"RC":3,"LIST":{"1":"x"}} A::PC,A::QC,A::RC,A::LIST 101 1 {"PC":1} false
B {"BC":4,"QC":2,"RC":3,"LIST":{"1":"x"}} B::BC,A::QC,A::RC,A::LIST 011 false {"BC":4} true
C {"QC":2,"RC":3,"LIST":{"1":"x"}} A::QC,A::RC,A::LIST 001 false [] true
{"QC":2,"RC":3,"LIST":{"1":"x"}}"#,
        0,
    );
}

#[test]
fn reflection_hides_private_statics_of_an_ancestor() {
    check(
        r#"class A { private static $ps = 1; protected static $qs = 2; public static $rs = 3; } class B extends A { private static $bs = 5; } class C extends B {} foreach (['A', 'B', 'C'] as $c) { $r = new ReflectionClass($c); echo "$c ", json_encode($r->getStaticProperties()), " "; try { echo json_encode($r->getStaticPropertyValue('ps')); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(); } echo " ", json_encode($r->getStaticPropertyValue('ps', 'dflt')), "\n"; }"#,
        r#"A {"ps":1,"qs":2,"rs":3} 1 1
B {"bs":5,"qs":2,"rs":3} ReflectionException: Property B::$ps does not exist "dflt"
C {"qs":2,"rs":3} ReflectionException: Property C::$ps does not exist "dflt""#,
        0,
    );
}

#[test]
fn reflection_knows_the_internal_classes_that_cannot_be_cloned() {
    check(
        r#"class MyEx extends Exception {} class MyAo extends ArrayObject {} class MyIt extends IteratorIterator {} class U { private function __clone() {} } class V {} foreach (['Exception', 'Error', 'TypeError', 'MyEx', 'SplFileObject', 'SplTempFileObject', 'Generator', 'Closure', 'Fiber', 'WeakReference', 'WeakMap', 'ArrayObject', 'MyAo', 'ArrayIterator', 'IteratorIterator', 'MyIt', 'AppendIterator', 'CachingIterator', 'RecursiveIteratorIterator', 'RegexIterator', 'GlobIterator', 'DirectoryIterator', 'SplObjectStorage', 'SplStack', 'SplFixedArray', 'ReflectionClass', 'ReflectionMethod', 'ReflectionNamedType', 'DateTime', 'DateTimeZone', 'stdClass', 'U', 'V', 'PDO', 'Iterator', 'UnitEnum'] as $c) { echo $c, '=', (int)(new ReflectionClass($c))->isCloneable(), ' '; } echo (int)(new ReflectionObject(new SplFileObject('php://memory')))->isCloneable();"#,
        r#"Exception=0 Error=0 TypeError=0 MyEx=0 SplFileObject=0 SplTempFileObject=0 Generator=0 Closure=1 Fiber=0 WeakReference=0 WeakMap=1 ArrayObject=1 MyAo=1 ArrayIterator=1 IteratorIterator=0 MyIt=0 AppendIterator=0 CachingIterator=0 RecursiveIteratorIterator=0 RegexIterator=0 GlobIterator=0 DirectoryIterator=1 SplObjectStorage=1 SplStack=1 SplFixedArray=1 ReflectionClass=0 ReflectionMethod=0 ReflectionNamedType=0 DateTime=1 DateTimeZone=1 stdClass=1 U=0 V=1 PDO=0 Iterator=0 UnitEnum=0 0"#,
        0,
    );
}
