<?php
function t($l, $f) { echo "#$l "; try { echo json_encode($f()); } catch (Throwable $e) { echo get_class($e), ':', $e->getMessage(), '@', $e->getLine(); } echo "\n"; }

function conv($n, $s, $f, $l) { if (!(error_reporting() & $n)) { return false; } throw new ErrorException($s, 0, $n, $f, $l); }
set_error_handler('conv');
class Cfg { private $d = ['a' => ['b' => 1], 'n' => null]; function get(string $k, $def = null) { try { $v = $this->d; foreach (explode('.', $k) as $seg) { $v = $v[$seg]; } return $v; } catch (ErrorException $e) { return $def; } }
  function strict(string $k) { $v = $this->d; foreach (explode('.', $k) as $seg) { $v = $v[$seg]; } return $v; } }
function parseInt(string $s): int { try { return $s + 0; } catch (ErrorException $e) { return -1; } catch (TypeError $e) { return -2; } }
function safeDiv($a, $b) { try { return $a / $b; } catch (DivisionByZeroError $e) { return INF; } finally { $GLOBALS['divs'] = ($GLOBALS['divs'] ?? 0) + 1; } }
function load($path) { $c = @file_get_contents($path); if ($c === false) { $e = error_get_last(); return 'fail:' . (bool) $e; } return $c; }
function coerce(int $n, float $f = 1.5, ?string $s = null) { try { return [$n, $f, $s]; } finally { } }
function render(array $vars) { extract($vars); try { return "$title by $author"; } catch (ErrorException $e) { return 'missing:' . substr($e->getMessage(), 0, 26); } }
t(1, fn() => [(new Cfg)->get('a.b'), (new Cfg)->get('a.x', 'def'), (new Cfg)->get('n.q', 'd2'), (new Cfg)->get('zz')]);
t(2, fn() => (new Cfg)->strict('a.x'));
t(3, fn() => [parseInt('12'), parseInt('12abc'), parseInt('abc')]);
t(4, fn() => [safeDiv(1, 2), safeDiv(1, 0), $GLOBALS['divs']]);
t(5, fn() => load('/nonexistent/file/x.txt'));
t(6, fn() => [@$nope, @$arr['k'], @(new stdClass)->p, @unserialize('garbage'), @hex2bin('zz'), @iconv('UTF-8', 'NOPE', 'x') === false]);
t(7, fn() => [coerce('5'), coerce(5, 2), coerce(1, 1, 's')]);
t(8, fn() => coerce(1.5));
t(9, fn() => coerce('x'));
t(10, fn() => [render(['title' => 'T', 'author' => 'A']), render(['title' => 'T'])]);
t(11, function() { $o = []; foreach (['1', 'x', '3'] as $s) { try { $o[] = $s * 2; } catch (TypeError $e) { $o[] = 'TE'; } catch (ErrorException $e) { $o[] = 'EE'; } } return $o; });
t(12, function() { $a = [1]; try { return $a[5]; } catch (ErrorException $e) { return [$e->getMessage(), $e->getSeverity() === E_WARNING, $e->getLine() === __LINE__]; } });
t(13, function() { try { $x = $undefinedVar + 1; return 'no'; } catch (ErrorException $e) { return [$e->getMessage(), $e->getLine() === __LINE__]; } });
t(14, function() { $f = function($a) { return $a . $missing; }; try { return $f('x'); } catch (ErrorException $e) { return [$e->getMessage(), $e->getTrace()[0]['function']]; } });
t(15, function() { try { return [1, 2] . ''; } catch (ErrorException $e) { return $e->getMessage(); } });
t(16, function() { $o = new stdClass; try { return $o->nope; } catch (ErrorException $e) { return $e->getMessage(); } });
t(17, function() { try { return str_repeat('x', -1); } catch (ValueError $e) { return 'VE'; } });
t(18, function() { $r = []; foreach ([0, 1] as $i) { try { $r[] = @$undef[$i]; $r[] = $undef2; } catch (ErrorException $e) { $r[] = 'E' . $i; } } return $r; });
t(19, function() { $prev = set_error_handler(fn() => true); $x = $nope1; restore_error_handler(); try { $y = $nope2; return 'no'; } catch (ErrorException $e) { return [is_callable($prev), 'restored']; } });
t(20, function() { $lvl = error_reporting(E_ALL & ~E_WARNING); try { $x = $nope; $y = [1][3]; return 'quiet'; } finally { error_reporting($lvl); } });
t(21, function() { try { trigger_error('custom', E_USER_NOTICE); } catch (ErrorException $e) { return [$e->getMessage(), $e->getSeverity() === E_USER_NOTICE]; } });
t(22, function() { try { return intdiv(1, 0); } catch (DivisionByZeroError $e) { return $e->getMessage(); } });
t(23, function() { $log = []; try { try { $x = $a1; } catch (ErrorException $e) { $log[] = 'in'; $y = $a2; } } catch (ErrorException $e) { $log[] = 'out:' . $e->getMessage(); } return $log; });
t(24, function() { $log = []; try { try { $x = $a1; } finally { $log[] = 'fin'; } } catch (ErrorException $e) { $log[] = $e->getMessage(); } return $log; });
t(25, function() { $w = function(?array $opts) { try { return $opts['k'] ?? ($opts['j'] . '!'); } catch (ErrorException $e) { return 'E:' . $e->getMessage(); } }; return [$w(['k' => 1]), $w(['j' => 'J']), $w([]), $w(null)]; });
t(26, function() { $s = 'abc'; try { return $s[10]; } catch (ErrorException $e) { return $e->getMessage(); } });
t(27, function() { try { return array_combine([1, 2], [1]); } catch (ValueError $e) { return 'VE'; } });
t(28, function() { $r = []; $g = (function() { try { yield 1; $x = $u; yield 2; } catch (ErrorException $e) { yield 'E'; } })(); foreach ($g as $v) { $r[] = $v; } return $r; });
t(29, function() { $c = new class { public int $n = 0; function set($v) { try { $this->n = $v; return 'ok'; } catch (TypeError $e) { return 'TE'; } } }; return [$c->set('5'), $c->set('x'), $c->set(2.5), $c->n]; });
t(30, function() { try { return (function(int ...$n) { return array_sum($n); })(1, '2', 3.0); } catch (Throwable $e) { return get_class($e); } });
t(31, function() { $r = @(function() { $x = $nope; return 'in@'; })(); try { $y = $nope2; } catch (ErrorException $e) { return [$r, 'after@ ok']; } return 'lost'; });
t(32, function() { try { @(function() { throw new DomainException('thrown under @'); })(); } catch (DomainException $e) { } try { $y = $nope2; } catch (ErrorException $e) { return 'reporting restored'; } return 'still silenced'; });
t(33, function() { $o = []; foreach ([1, 2] as $i) { try { @(function() use ($i) { $z = $q; if ($i == 1) throw new DomainException('d'); })(); $o[] = 'ok'; } catch (DomainException $e) { $o[] = 'D'; } try { $o[] = $nope; } catch (ErrorException $e) { $o[] = 'E'; } } return $o; });
