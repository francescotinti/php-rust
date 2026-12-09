<?php
set_error_handler(function($n,$s,$f,$l){ echo "[$n:$s@$l]"; return true; });
function t($l,$f){ echo "#$l "; try { echo json_encode($f()), "\n"; } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(),"\n"; } }
#[\Deprecated("gone")] const GC = 5;
class TC { const int A = 1; const string|int B = 'b'; final const array C = [1]; public function __construct(final public int $fp = 1, public private(set) array $list = []) {} #[\Override] public function __toString(): string { return 'tc'; } }
class St { public static private(set) int $n = 1; static function inc() { return ++self::$n; } }
interface HasP { public int $val { get; } }
class ImplP implements HasP { public int $val = 3; }
abstract class AbsH { abstract public string $name { get; set; } public function hello() { return "hi {$this->name}"; } }
class ConH extends AbsH { public string $name = 'n'; }
class CE { const F = static function(int $x) { return $x * 2; }; const G = strlen(...); public function __construct(public Closure $c = static function() { return 'def'; }) {} }
enum Suit: string { case H = 'h'; case S = 's'; const Wild = self::S; public static function fromChar(string $c): self { return self::from($c); } public function label(): string { return ucfirst($this->name); } }
t(1, function(){ return GC; });
t(2, function(){ return [TC::A, TC::B, TC::C, (string)new TC, (new ReflectionClassConstant('TC', 'A'))->getType()?->getName(), (new ReflectionClassConstant('TC', 'B'))->hasType()]; });
t(3, function(){ $t = new TC(2, [1]); return [$t->fp, $t->list, (new ReflectionProperty('TC', 'fp'))->isFinal()]; });
t(4, function(){ St::inc(); return St::$n; });
t(5, function(){ St::$n = 9; return St::$n; });
t(6, function(){ return [(new ImplP)->val, (new ConH)->hello(), (new ReflectionProperty('AbsH', 'name'))->isAbstract()]; });
t(7, function(){ return [(CE::F)(4), (CE::G)('abc'), (new CE)->c->__invoke()]; });
t(8, function(){ return [Suit::Wild, Suit::fromChar('h')->label(), Suit::H instanceof UnitEnum, Suit::H instanceof BackedEnum, Suit::tryFrom('x'), array_map(fn($c) => $c->value, Suit::cases())]; });
t(9, function(){ $f = function() { return Closure::getCurrent() === $this ? 1 : (Closure::getCurrent() instanceof Closure); }; return $f(); });
t(10, function(){ $fact = fn(int $n) => $n <= 1 ? 1 : $n * Closure::getCurrent()($n - 1); return $fact(5); });
t(11, function(){ return [get_exception_handler(), get_error_handler() !== null, array_first(['x' => 1]), array_last([])]; });
t(12, function(){ return [json_validate('{"a":1}'), json_validate('{a}'), mb_str_pad('é', 3, '*', STR_PAD_BOTH), str_increment('Az'), str_decrement('Ba'), mb_rtrim('é  '), grapheme_str_split('añb') ?? 0]; });
t(13, function(){ $c = 'TC'; $k = 'A'; return [$c::{$k}, TC::{'B'}, Suit::{'H'}->value]; });
t(14, function(){ return [new TC()->fp, new TC(5)::A, new class { public $q = 2; }->q, new ArrayObject([1, 2])->count()]; });
t(15, function(){ $r = new ReflectionClass('TC'); $o = $r->newLazyProxy(fn() => new TC(8)); return [$r->isUninitializedLazyObject($o), $o->fp, $r->isUninitializedLazyObject($o)]; });
t(16, function(){ $a = [3, 1, 2]; return [array_find($a, fn($v) => $v < 3), array_find_key($a, fn($v, $k) => $k == 2), array_any([], fn() => true), array_all([], fn() => false)]; });
t(17, function(){ function nv(): never { throw new LogicException('nv'); } try { nv(); } catch (LogicException $e) { return $e->getMessage(); } });
t(18, function(){ $f = function((Countable&ArrayAccess)|null $x = null): static|null { return null; }; $r = new ReflectionFunction($f); return [(string)$r->getParameters()[0]->getType(), (string)$r->getReturnType()]; });
t(19, function(){ #[\Attribute(Attribute::TARGET_CONSTANT)] class CA {} return defined('GC'); });
t(20, function(){ $x = new Random\Randomizer(new Random\Engine\Mt19937(42)); return [$x->getInt(1, 100), strlen($x->getBytes(4)), $x->getBytesFromString('ab', 3), count($x->shuffleArray([1, 2, 3]))]; });
t(21, function(){ return [PHP_OS_FAMILY, PHP_INT_SIZE, PHP_FLOAT_DIG, PHP_VERSION_ID >= 80500, E_STRICT ?? null]; });
t(22, function(){ $o = new class { public function __construct(public readonly array $a = [1]) {} }; try { $o->a[] = 2; } catch (Error $e) { return $e->getMessage(); } });
t(23, function(){ return [(new ReflectionFunction('strlen'))->isDeprecated(), (new ReflectionConstant('GC'))->isDeprecated(), (new ReflectionConstant('PHP_VERSION'))->getName(), (new ReflectionConstant('GC'))->getValue()]; });
t(24, function(){ $s = new SplObjectStorage; $o = new stdClass; $s[$o] = 1; return [$s->contains($o), count($s), isset($s[$o])]; });
