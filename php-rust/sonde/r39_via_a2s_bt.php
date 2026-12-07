<?php
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', substr($e->getMessage(), 0, 60), ' @', $e->getLine(), "\n"; } }

function k() { try { $z = 1; } catch (Exception $e) { return 'KC'; } return 'k'; }
function ka($a, $b = 2, ...$r) { try { $z = 1; } catch (Throwable $e) { return 'KC'; } return "ka$a$b" . count($r); }
function cmp($a, $b) { try { return $a <=> $b; } catch (Throwable $e) { return 0; } }
class K implements Countable, ArrayAccess, IteratorAggregate, JsonSerializable {
  public $p = 1; public $log = '';
  function __construct($a = 0) { try { $this->p = $a; } catch (Throwable $e) { $this->log = 'CC'; } }
  function m($a = 1) { try { return "m$a"; } catch (Throwable $e) { return 'MC'; } }
  static function s($a = 1) { try { return "s$a"; } catch (Throwable $e) { return 'SC'; } }
  function count(): int { try { return 3; } catch (Throwable $e) { return 0; } }
  function offsetGet($o): mixed { try { return "og$o"; } catch (Throwable $e) { return 'OC'; } }
  function offsetSet($o, $v): void { try { $this->log .= "os"; } catch (Throwable $e) { } }
  function offsetExists($o): bool { try { return true; } catch (Throwable $e) { return false; } }
  function offsetUnset($o): void { try { $this->log .= "ou"; } catch (Throwable $e) { } }
  function getIterator(): Iterator { try { return new ArrayIterator([1, 2]); } catch (Throwable $e) { return new ArrayIterator([]); } }
  function jsonSerialize(): mixed { try { return ['j' => 1]; } catch (Throwable $e) { return 'JC'; } }
  function __toString() { try { return 'ts'; } catch (Throwable $e) { return 'TC'; } }
  function __get($n) { try { return "g$n"; } catch (Throwable $e) { return 'GC'; } }
  function __set($n, $v) { try { $this->log .= "set$n"; } catch (Throwable $e) { } }
  function __isset($n) { try { return true; } catch (Throwable $e) { return false; } }
  function __unset($n) { try { $this->log .= "unset"; } catch (Throwable $e) { } }
  function __call($n, $a) { try { return "call$n"; } catch (Throwable $e) { return 'CaC'; } }
  static function __callStatic($n, $a) { try { return "cs$n"; } catch (Throwable $e) { return 'CsC'; } }
  function __invoke($a = 1) { try { return "inv$a"; } catch (Throwable $e) { return 'IC'; } }
  function __clone() { try { $this->log .= 'cl'; } catch (Throwable $e) { } }
  function __serialize(): array { try { return ['p' => 1]; } catch (Throwable $e) { return []; } }
  function __unserialize(array $d): void { try { $this->p = 9; } catch (Throwable $e) { } }
  function __debugInfo() { try { return ['d' => 1]; } catch (Throwable $e) { return []; } }
}
class PH { public $v { get { try { return 'hg'; } catch (Throwable $e) { return 'HC'; } } set { try { $this->v = $value; } catch (Throwable $e) { } } } }
enum E: int { case A = 1; function lab() { try { return 'lab'; } catch (Throwable $e) { return 'EC'; } } static function mk() { try { return self::A; } catch (Throwable $e) { return null; } } }
function gen() { try { yield 'a'; yield 'b'; } catch (Throwable $e) { yield 'GC'; } }
set_error_handler(function($n,$s,$f,$l){ echo "[", substr($s,0,30), " L$l ", basename($f), " bt=", implode('<', array_map(fn($x) => $x['function'], array_slice(debug_backtrace(), 1, 4))), "]"; return true; });
t(1, function() { $a = [1]; return "$a" . (new ReflectionFunction('k'))->invoke(); });
t(2, function() { $a = [1]; return "$a" . (new ReflectionFunction('ka'))->invokeArgs([1, 2, 3]); });
t(3, function() { $a = [1]; return "$a" . (new ReflectionMethod('K', 'm'))->invoke(new K, 5); });
t(4, function() { $a = [1]; return "$a" . (new ReflectionMethod('K', 's'))->invoke(null, 5); });
t(5, function() { $a = [1]; return "$a" . (new ReflectionClass('K'))->newInstance(4)->p; });
t(6, function() { $a = [1]; return "$a" . (new ReflectionClass('K'))->newInstanceArgs([4])->p; });
t(7, function() { $a = [1]; return "$a" . count(new K); });
t(8, function() { $a = [1]; return "$a" . (new K)['x']; });
t(9, function() { $a = [1]; return "$a" . json_encode(new K); });
t(10, function() { $a = [1]; return "$a" . implode(',', [new K, new K]); });
t(11, function() { $a = [1]; return "$a" . strlen(new K); });
t(12, function() { $a = [1]; return "$a" . (new K)->zz; });
t(13, function() { $a = [1]; return "$a" . (new K)->zz(); });
t(14, function() { $a = [1]; return "$a" . K::zz(); });
t(15, function() { $a = [1]; return "$a" . (new K)(3); });
t(16, function() { $a = [1]; return "$a" . call_user_func('k'); });
t(17, function() { $a = [1]; return "$a" . call_user_func_array('ka', ['b' => 5, 'a' => 1]); });
t(18, function() { $a = [1]; return "$a" . call_user_func([new K, 'm'], 2); });
t(19, function() { $a = [1]; return "$a" . implode(',', array_map('k', [1, 2])); });
t(20, function() { $a = [1]; return "$a" . implode(',', iterator_to_array(new K)); });
t(21, function() { $a = [1]; return "$a" . implode(',', iterator_to_array(gen())); });
t(22, function() { $a = [1]; return "$a" . serialize(new K); });
t(23, function() { $a = [1]; return "$a" . unserialize('O:1:"K":1:{s:1:"p";i:1;}')->p; });
t(24, function() { $a = [1]; return "$a" . (clone new K)->log; });
t(25, function() { $a = [1]; return "$a" . (new PH)->v; });
t(26, function() { $a = [1]; return "$a" . E::A->lab(); });
t(27, function() { $a = [1]; return "$a" . E::mk()->value; });
t(28, function() { $a = [1]; return "$a" . (function() { $a = [3, 1, 2]; usort($a, 'cmp'); return implode($a); })(); });
t(29, function() { $a = [1]; return "$a" . (function() { $a = new ArrayObject([3, 1, 2]); $a->uasort('cmp'); return implode($a->getArrayCopy()); })(); });
t(30, function() { $a = [1]; return "$a" . implode(iterator_to_array(new CallbackFilterIterator(new ArrayIterator([1, 2, 3]), function($v) { try { return $v > 1; } catch (Throwable $e) { return false; } }), false)); });
t(31, function() { $a = [1]; return "$a" . preg_replace_callback('/a/', function($m) { try { return 'b'; } catch (Throwable $e) { return 'c'; } }, 'aa'); });
t(32, function() { $a = [1]; return "$a" . (function() { $o = new K; $o->q = 5; return $o->log; })(); });
t(33, function() { $a = [1]; return "$a" . (function() { $o = new K; return isset($o->q) ? 'y' : 'n'; })(); });
t(34, function() { $a = [1]; return "$a" . (function() { $o = new K; unset($o->q); return $o->log; })(); });
t(35, function() { $a = [1]; return "$a" . (function() { $o = new K; $o['a'] = 1; unset($o['b']); return $o->log . (isset($o['c']) ? 'y' : 'n'); })(); });
t(36, function() { $a = [1]; return "$a" . (function() { $r = ''; foreach (new K as $v) { $r .= $v; } return $r; })(); });
t(37, function() { $a = [1]; return "$a" . (function() { $r = ''; foreach (gen() as $v) { $r .= $v; } return $r; })(); });
t(38, function() { $a = [1]; return "$a" . (new K)->m(...)(); });
t(39, function() { $a = [1]; return "$a" . K::s(...)(7); });
t(40, function() { $a = [1]; return "$a" . array_sum(array_filter([1, 2, 3], function($v) { try { return $v > 1; } finally { } })); });
t(41, function() { $a = [1]; return "$a" . (function() { $a = [1, 2]; array_walk($a, function(&$v, $k) { try { $v++; } finally { } }); return implode($a); })(); });
t(42, function() { $a = [1]; return "$a" . ka(b: 5, a: 1); });
t(43, function() { $a = [1]; return "$a" . ka(...['b' => 5, 'a' => 1]); });
t(44, function() { $a = [1]; return "$a" . (new K(a: 3))->p; });
t(45, function() { $a = [1]; return "$a" . sprintf('%s', new K); });
t(46, function() { $a = [1]; return "$a" . (string) new K; });
t(47, function() { $a = [1]; return "$a" . in_array('ts', [new K]) ? 'y' : 'n'; });
t(48, function() { $a = [1]; return "$a" . str_replace('t', 'x', new K); });
