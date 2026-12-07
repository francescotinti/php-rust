<?php

namespace N1 { class Q { function m(){ return static::class; } static function s(){ return static::class; } } class Q2 extends Q {} }
namespace {
function t($l,$f){ echo "#$l "; try{ $r=$f(); echo json_encode($r instanceof Closure ? 'closure' : $r),"\n"; }catch(\Throwable $e){ echo get_class($e),': ',$e->getMessage(),"\n"; } }
enum Su: string { case H='h'; case S='s'; const X = self::H; function label(){ return ucfirst($this->value); } static function mk(){ return static::S; } }
enum Pu { case A; case B; }
interface I { const C = 1; static function is(); function im(); }
abstract class AB implements I { static function is(){ return static::class; } abstract function am(); function im(){ return 'im'; } }
class CC extends AB { function am(){ return 'am'; } function __invoke($x){ return "inv$x"; } function __toString(){ return 'str'; } function __get($n){ return "get$n"; } }
function gen(){ $x = yield 1; yield $x; }
t(1, fn()=> (new ReflectionMethod(Su::class,'cases'))->getClosure()());
t(2, fn()=> (new ReflectionMethod(Su::class,'from'))->getClosure()('h'));
t(3, fn()=> (new ReflectionMethod(Su::class,'tryFrom'))->getClosure()('zz'));
t(4, fn()=> (new ReflectionMethod(Pu::class,'cases'))->getClosure()());
t(5, fn()=> (new ReflectionMethod('\\Su','cases'))->getClosure()());
t(6, fn()=> (new ReflectionMethod(Su::H,'label'))->getClosure(Su::S)());
t(7, fn()=> (new ReflectionMethod('Su::mk'))->getClosure()());
t(8, fn()=> ReflectionMethod::createFromMethodName('\\Su::mk')->getClosure()());
t(9, fn()=> ReflectionMethod::createFromMethodName('Su::from')->getClosure()('s'));
t(10, fn()=> (new ReflectionEnum(Su::class))->getMethod('cases')->getClosure()());
t(11, fn()=> (new ReflectionMethod('\\N1\\Q','m'))->getClosure(new N1\Q2)());
t(12, fn()=> (new ReflectionMethod('\\N1\\Q2','s'))->getClosure()());
t(13, fn()=> (new ReflectionMethod('\\n1\\q2','M'))->getClosure(new N1\Q)());
t(14, fn()=> (new ReflectionMethod('\\N1\\Q2::s'))->getClosure()());
t(15, fn()=> (new ReflectionMethod('\\N1\\Q','m'))->class);
t(16, fn()=> (new ReflectionMethod('\\N1\\Q2','m'))->getDeclaringClass()->getName());
t(17, fn()=> (new ReflectionMethod('\\N1\\Q','m'))->invoke(new N1\Q2));
t(18, fn()=> (new ReflectionMethod('\\N1\\Q','s'))->invoke(null));
t(19, fn()=> (new ReflectionMethod('Closure','bind'))->getClosure()(fn()=>static::class, null, CC::class)());
t(20, fn()=> (new ReflectionMethod('Closure','fromCallable'))->getClosure()('strlen')('abc'));
t(21, fn()=> (new ReflectionMethod('Closure','call'))->getClosure(function(){ return get_class($this); })(new CC));
t(22, fn()=> (new ReflectionMethod('Closure','bindTo'))->getClosure(function(){ return get_class($this); })(new CC)());
t(23, fn()=> (new ReflectionMethod('Closure','__invoke'))->getClosure(fn($x)=>$x*2)(4));
t(24, function(){ $g = gen(); return (new ReflectionMethod('Generator','current'))->getClosure($g)(); });
t(25, function(){ $g = gen(); $g->current(); return (new ReflectionMethod('Generator','send'))->getClosure($g)('sent'); });
t(26, fn()=> (new ReflectionMethod('I','is'))->getClosure());
t(27, fn()=> (new ReflectionMethod('AB','is'))->getClosure()());
t(28, fn()=> (new ReflectionMethod('CC','is'))->getClosure()());
t(29, fn()=> (new ReflectionMethod('AB','im'))->getClosure(new CC)());
t(30, fn()=> (new ReflectionMethod('CC','__invoke'))->getClosure(new CC)(7));
t(31, fn()=> (new ReflectionMethod('CC','__toString'))->getClosure(new CC)());
t(32, fn()=> (new ReflectionMethod('CC','__get'))->getClosure(new CC)('zz'));
t(33, fn()=> (new ReflectionMethod('ArrayObject','count'))->getClosure(new ArrayObject([1,2]))());
t(34, fn()=> (new ReflectionMethod('ArrayIterator','current'))->getClosure(new ArrayIterator([5]))());
t(35, fn()=> (new ReflectionMethod('Exception','getMessage'))->getClosure(new RuntimeException('rm'))());
t(36, fn()=> (new ReflectionMethod('DateTime','format'))->getClosure(new DateTime('2020-01-02 UTC'))('Y-m-d'));
t(37, fn()=> (new ReflectionMethod('DateTimeImmutable','createFromFormat'))->getClosure()('Y-m-d H:i:s','2020-01-02 00:00:00', new DateTimeZone('UTC'))->format('Y'));
t(38, fn()=> (new ReflectionMethod('SplObjectStorage','count'))->getClosure(new SplObjectStorage)());
t(39, fn()=> (new ReflectionMethod('SplFixedArray','getSize'))->getClosure(new SplFixedArray(3))());
t(40, fn()=> (new ReflectionMethod('WeakReference','create'))->getClosure()(new CC)->get() instanceof CC);
t(41, fn()=> (new ReflectionMethod('SplStack','push'))->getClosure($s = new SplStack)(1) ?? count($s));
t(42, fn()=> (new ReflectionMethod('UnitEnum','cases'))->getClosure());
t(43, fn()=> (new ReflectionMethod('BackedEnum','from'))->getClosure());
}
