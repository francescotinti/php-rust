<?php
$GLOBALS['n']=0;
function t($f){ $n=++$GLOBALS['n']; echo "#$n "; try{ echo json_encode($f()),"\n"; }catch(\Throwable $e){ echo get_class($e),': ',$e->getMessage(),"\n"; } }
class MA extends ArrayObject { function __construct($a = [], public $tag = 't'){ parent::__construct($a, ArrayObject::ARRAY_AS_PROPS, 'ArrayIterator'); } }
class MI extends ArrayIterator {}
class MB extends ArrayObject {}
enum Z: int { case A = 1; case B = 2; const D = self::A; static function f($v){ return self::from(value: $v); } }
enum Sx: string { case X = 'x'; }
t(fn() => count(new ArrayObject([1, 2], 0, 'MI')));
t(fn() => get_class((new ArrayObject([1, 2], 0, 'MI'))->getIterator()));
t(fn() => (new MA(['a' => 1]))->a);
t(fn() => (new MB(['a' => 1], ArrayObject::ARRAY_AS_PROPS))->a);
t(fn() => (new MB(flags: 2, array: ['q' => 5]))->q);
t(fn() => (new MB(...['array' => [1, 2, 3]]))->count());
t(fn() => (new ArrayObject(new ArrayObject([1, 2])))->getArrayCopy());
t(fn() => (new ArrayObject(new MI([4])))->getArrayCopy());
t(fn() => count(new ArrayObject((object) ['a' => 1])));
t(fn() => new ArrayObject(5));
t(fn() => new ArrayObject([], []));
t(fn() => new ArrayObject([], 0, 'stdClass'));
t(fn() => new ArrayObject([], 0, 'arrayiterator') instanceof ArrayObject);
t(fn() => new ArrayObject([], 1.0) instanceof ArrayObject);
t(fn() => (new ArrayObject([], '2'))->getFlags());
t(fn() => unserialize(serialize(new MA([1, 2])))->count());
t(fn() => (clone new MB([1, 2, 3]))->count());
t(function () { $a = new MB([1]); $o = $a->exchangeArray([5, 6]); return [$o, count($a)]; });
t(fn() => (new ReflectionClass('MB'))->newInstanceArgs([[1, 2], 0])->count());
t(fn() => (new ReflectionClass('MB'))->newInstanceWithoutConstructor() instanceof MB);
t(fn() => count((new ReflectionMethod('ArrayObject', '__construct'))->getParameters()));
t(fn() => iterator_to_array(new ArrayIterator([1, 2], 0)));
t(fn() => Z::from(2)->name);
t(fn() => Z::from(value: 1)->name);
t(fn() => Z::tryFrom(value: 9));
t(fn() => Z::from(...['value' => 2])->name);
t(fn() => Z::from(...['value' => 2], ...[1])->name);
t(fn() => Z::from(...['v' => 2]));
t(fn() => Z::tryFrom(...['value' => 1, 'x' => 1]));
t(fn() => Z::f('2')->name);
t(fn() => call_user_func_array([Z::class, 'from'], ['value' => 1])->name);
t(fn() => call_user_func_array('Z::tryFrom', [7]));
t(fn() => array_map(Z::from(...), [1, 2])[1]->name);
t(fn() => array_map([Sx::class, 'tryFrom'], ['x', 'y']));
t(fn() => Z::D->name . count(Z::cases()));
t(fn() => new Exception(code: 5, message: 'm') instanceof Exception);
t(fn() => (new Exception(...['message' => 'q', 'code' => 3]))->getCode());
t(fn() => DateTime::createFromFormat(format: 'Y-m-d', datetime: '2020-01-02')->format('Y'));
t(fn() => SplFixedArray::fromArray(array: [1, 2])->getSize());
t(fn() => (new DateTime('2020-01-01'))->setDate(day: 5, month: 2, year: 2021)->format('Y-m-d'));
