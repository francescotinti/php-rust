<?php
function t($l, $f) { echo "#$l "; try { $r = $f(); echo is_object($r) && !($r instanceof JsonSerializable) ? get_class($r) : json_encode($r), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), ' @', $e->getLine(), "\n"; } }
set_error_handler(function($n,$s,$f,$l){ echo "[E$n:$s]"; return true; });

class MyAO extends ArrayObject { public $extra = 'e'; function __construct($a = [], $x = 'x') { parent::__construct($a, ArrayObject::ARRAY_AS_PROPS); $this->extra = $x; } }
class Bare extends ArrayObject {}
class It2 extends ArrayIterator {}
enum Z: int { case One = 1; case Two = 2; const D = self::One; static function pick($v) { return self::tryFrom($v)?->name; } function next() { return self::from($this->value % 2 + 1); } }
enum Sx: string implements JsonSerializable { case A = 'a'; function jsonSerialize(): mixed { return 'S:' . $this->value; } }
enum Pure { case P; case Q; }

t(1, fn() => count(new ArrayObject([1, 2, 3])));
t(2, fn() => (new ArrayObject(['a' => 1], ArrayObject::ARRAY_AS_PROPS))->a);
t(3, fn() => (new MyAO(['k' => 'v']))->k);
t(4, fn() => (new MyAO(['k' => 'v'], 'y'))->extra);
t(5, fn() => iterator_to_array(new Bare(['x' => 1])));
t(6, fn() => get_class((new ArrayObject([1], 0, 'It2'))->getIterator()));
t(7, fn() => new ArrayObject([1], 0, 'stdClass'));
t(8, fn() => new ArrayObject(5));
t(9, fn() => new ArrayObject([], 'zz'));
t(10, fn() => (new ArrayObject(new ArrayObject([4, 5])))->getArrayCopy());
t(11, fn() => (new ArrayObject((object) ['p' => 1]))->getArrayCopy());
t(12, fn() => unserialize(serialize(new ArrayObject([1, 2])))->getArrayCopy());
t(13, fn() => (clone new MyAO(['c' => 1]))->c);
t(14, fn() => (new ReflectionClass('ArrayObject'))->newInstanceArgs([[1, 2]])->count());
t(15, fn() => (new ArrayObject(array: [7]))->count());
t(16, fn() => (new ArrayObject(flags: 0, array: [7, 8]))->count());
t(17, fn() => (new ArrayObject(...['array' => [1]]))->count());
t(18, function () { $o = new ArrayObject([3, 1, 2]); $o->exchangeArray([9]); return $o->getArrayCopy(); });
t(19, function () { $o = new ArrayObject([]); $o[] = 1; $o['k'] = 2; unset($o[0]); return [isset($o['k']), count($o)]; });
t(20, fn() => iterator_to_array(new ArrayIterator(['a' => 1, 'b' => 2])));
t(21, fn() => (new ArrayIterator([1, 2, 3], 0))->count());
t(22, fn() => Z::from(1)->name);
t(23, fn() => Z::from(value: 2)->name);
t(24, fn() => Z::tryFrom(9));
t(25, fn() => Z::from(9));
t(26, fn() => Z::from('2')->name);
t(27, fn() => Z::pick(2));
t(28, fn() => Z::One->next()->name);
t(29, fn() => Z::D->name);
t(30, fn() => array_map(fn($c) => $c->name, Z::cases()));
t(31, fn() => call_user_func_array([Z::class, 'from'], ['value' => 1])->name);
t(32, fn() => call_user_func_array('Z::from', ['nope' => 1]));
t(33, fn() => call_user_func_array('Z::tryFrom', [1, 2]));
t(34, fn() => Z::from(...['value' => 1], ...[2]));
t(35, fn() => json_encode([Sx::A, Z::Two]));
t(36, fn() => Sx::from('a') === Sx::A);
t(37, fn() => Pure::P->name . count(Pure::cases()));
t(38, fn() => Pure::from(1));
t(39, fn() => (Z::from(...))(2)->name);
t(40, fn() => array_map(Z::tryFrom(...), [1, 5]));
t(41, fn() => new SplFixedArray(2) instanceof Countable);
t(42, fn() => SplFixedArray::fromArray([1, 2])->getSize());
