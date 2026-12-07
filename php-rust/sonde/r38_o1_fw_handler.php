<?php
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', substr($e->getMessage(), 0, 60), ' @', $e->getLine(), "\n"; } }
class Cache { private $d = ['k' => 'v']; function get($k, $def = null) { try { return $this->d[$k] ?? throw new OutOfBoundsException($k); } catch (OutOfBoundsException $e) { return $def; } }
  function remember($k, callable $cb) { try { return $this->d[$k] ??= $cb(); } finally { $this->hits = ($this->hits ?? 0) + 1; } } public $hits; }
class Tr { static function __(string $s) { try { return strtoupper($s); } catch (Throwable $e) { return $s; } } }
function esc($s) { try { return htmlspecialchars((string) $s); } catch (Throwable $e) { return ''; } }
function q() { return @(function () { try { return 1; } finally { } })(); }
function opt($name, $def = false) { static $o = ['a' => 1]; try { return $o[$name] ?? $def; } finally { } }
class View { public $data = []; function render() { ob_start(); try { echo 'T:', $this->data['title'], '|', esc($this->data['body'] ?? 'b'); } finally { $out = ob_get_clean(); } return $out; }
  function __get($n) { try { return $this->data[$n]; } catch (Throwable $e) { return null; } } }
class Pipe { function run($v, array $stages) { foreach ($stages as $s) { try { $v = $s($v); } catch (DomainException $e) { $v = 'dom'; } } return $v; } }
function lazy() { try { yield 1; yield 2; } finally { } }
set_error_handler(function($n,$s,$f,$l){ echo "[H $s L$l er=", error_reporting(), "]"; return true; });
t(1, function () { $c = new Cache; echo 'x=' . $missing . $c->get('k'); return 1; });
t(2, function () { $c = new Cache; return sprintf('%s/%s', $row['name'], $c->get('zz', 'def')); });
t(3, function () { $row = []; return sprintf('%s/%s', $row['name'], Tr::__('hello')); });
t(4, function () { $row = ['a' => [1]]; return trim("{$row['a']} " . Tr::__('x')); });
t(5, function () { echo '<td>' . $undefinedCell . esc('<b>') . '</td>'; return 0; });
t(6, function () { return implode(' ', [$cls, esc('a'), opt('a')]); });
t(7, function () { return strlen($u . q()); });
t(8, function () { echo $u . q(); return 0; });
t(9, function () { return str_pad($label, 4, '-') . opt('zz', 'no'); });
t(10, function () { return str_pad($label . opt('zz', 'no'), 4, '-'); });
t(11, function () { $v = new View; return $v->render(); });
t(12, function () { $v = new View; $v->data = ['title' => 'T']; return strlen($u . $v->render()); });
t(13, function () { $v = new View; return strtoupper($u . $v->nothere); });
t(14, function () { $c = new Cache; return ucfirst($prefix . $c->remember('n', fn() => 'made')); });
t(15, function () { return (new Pipe)->run(1, [fn($v) => $v + $undef1, fn($v) => max($undef2, $v), fn($v) => throw new DomainException('d')]); });
t(16, function () { return (new Pipe)->run('a', [fn($v) => $v . $nope . esc('<'), 'strtoupper']); });
t(17, function () { $o = []; foreach (lazy() as $v) { $o[] = strlen($u . $v); } return $o; });
t(18, function () { $g = lazy(); return max($u, $g->current()); });
t(19, function () { $g = lazy(); $g->current(); $g->next(); return [strlen($u . $g->current()), $g->valid()]; });
t(20, function () { $x = [1, 2]; return array_map(fn($i) => $i . $undefInMap . esc($i), $x); });
t(21, function () { $s = 'abc'; return strrev($s[10] . esc('z')); });
t(22, function () { $n = null; return strlen($n['k']['j'] . esc('z')); });
t(23, function () { $o = new stdClass; return strlen($o->missing . Tr::__('p')); });
t(24, function () { return number_format("12abc" + opt('a')); });
t(25, function () { return abs("12abc" * 1) + opt('a'); });
t(26, function () { $a = [1]; return strlen($a . esc('q')); });
t(27, function () { return intdiv(7, 2) . $u . opt('a') . PHP_EOL === '' ; });
t(28, function () { return json_encode(['a' => $u, 'b' => esc('<')]); });
t(29, function () { return [isset($u), empty($u), $u ?? 'd', esc('x')]; });
t(30, function () { $c = new Cache; return in_array($needle, [$c->get('k')], true); });
