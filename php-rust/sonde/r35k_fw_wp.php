<?php
set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
function cc($f) { if (!$f instanceof Closure) return json_encode($f); $r = new ReflectionFunction($f); return $r->getName() . '|' . ($r->getClosureCalledClass()?->name ?? 'null') . '/' . ($r->getClosureScopeClass()?->name ?? 'null') . '/' . ($r->getClosureThis() ? get_class($r->getClosureThis()) : 'null') . '/' . json_encode($r->isStatic()); }
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }

class WP_Hook { public $cbs = []; function add($cb, $prio = 10, $n = 1) { $this->cbs[$prio][] = ['f' => $cb, 'n' => $n]; ksort($this->cbs); }
  function apply($value, $args) { foreach ($this->cbs as $list) foreach ($list as $the_) { $args[0] = $value; if ($the_['n'] == 0) $value = call_user_func($the_['f']); elseif ($the_['n'] >= count($args)) $value = call_user_func_array($the_['f'], $args); else $value = call_user_func_array($the_['f'], array_slice($args, 0, $the_['n'])); } return $value; }
  function do_action($args) { foreach ($this->cbs as $list) foreach ($list as $the_) { call_user_func_array($the_['f'], array_slice($args, 0, $the_['n'])); } } }
$wp_filter = [];
function add_filter($tag, $cb, $prio = 10, $n = 1) { global $wp_filter; ($wp_filter[$tag] ??= new WP_Hook)->add($cb, $prio, $n); return true; }
function apply_filters($tag, $value, ...$args) { global $wp_filter; if (!isset($wp_filter[$tag])) return $value; array_unshift($args, $value); return $wp_filter[$tag]->apply($value, $args); }
function do_action($tag, ...$arg) { global $wp_filter; if (!isset($wp_filter[$tag])) return; if (empty($arg)) $arg[] = ''; elseif (is_array($arg[0]) && 1 === count($arg[0]) && isset($arg[0][0]) && is_object($arg[0][0])) $arg[0] = $arg[0][0]; $wp_filter[$tag]->do_action($arg); }
function do_action_ref_array($tag, $args) { global $wp_filter; if (isset($wp_filter[$tag])) $wp_filter[$tag]->do_action($args); }
class WP_Widget { public $id; public $log = []; function __construct($id = 'base', $name = 'n', $opts = []) { $this->id = $id . '/' . static::class . '/' . get_class($this); } function WP_Widget($id) { WP_Widget::__construct($id); }
  function _register() { add_filter('widget_title', [$this, 'title'], 10, 2); add_filter('widget_title', [&$this, 'title2'], 5); add_filter('init', [$this, 'on_init'], 10, 3); add_filter('init', Closure::fromCallable([$this, 'priv_init'])); add_filter('init', $this->priv_init(...), 11, 2); add_filter('init', [static::class, 'sinit'], 12, 0); add_filter('init', static::class . '::sinit', 13); add_filter('init', ['WP_Widget', 'sinit'], 14); add_filter('pre', [$this, 'byref'], 10, 2); }
  function title($t, $inst = null) { return $t . '+' . $this->id . json_encode($inst); } function title2($t) { return "<$t>"; } function on_init($a = 'da', $b = 'db', $c = 'dc') { $this->log[] = "on_init $a $b $c " . func_num_args(); }
  private function priv_init($a = 'pa', $b = 'pb') { $this->log[] = "priv $a $b " . static::class; } function who() { return 'W' . static::class . '.' . get_class($this); } static function sinit($a = 'sa') { echo '[sinit ' . static::class . " $a]"; } function byref(&$q, $x = null) { $q->seen = ($q->seen ?? 0) + 1; $this->log[] = 'byref'; return $q; } }
class My_Widget extends WP_Widget { function __construct() { parent::__construct('my', 'My'); } function title($t, $inst = null) { return 'My:' . parent::title($t, $inst); } static function sinit($a = 'msa') { echo '[My.sinit ' . static::class . " $a]"; } }
class Old_Widget extends WP_Widget { function __construct() { WP_Widget::__construct('old'); } function Old_Widget() { $this->WP_Widget('oldstyle'); } function title($t, $inst = null) { return 'Old:' . WP_Widget::title($t, $inst); } function who() { return static::class . '.' . get_class($this); } function chain() { return [WP_Widget::who(), self::who(), static::who(), parent::who(), Old_Widget::who()]; } }
class Walker { function walk($els, $depth, ...$args) { $out = ''; foreach ($els as $e) $this->display($e, $depth, $args, $out); return $out; } function display($e, $depth, $args, &$out) { $cb_args = array_merge([&$out, $e, $depth], $args); call_user_func_array([$this, 'start_el'], $cb_args); call_user_func_array([$this, 'end_el'], $cb_args); }
  function start_el(&$output, $el, $depth = 0, $args = [], $id = 0) { $output .= str_repeat('-', $depth) . "<$el" . json_encode($args) . $id . '>'; } function end_el(&$output, $el, $depth = 0, $args = []) { $output .= "</$el>"; } }
class Walker2 extends Walker { function start_el(&$output, $el, $depth = 0, $args = [], $id = 0) { parent::start_el($output, strtoupper($el), $depth, $args, $id); Walker::end_el($output, 'x'); } }
$i = 0;
$w = new WP_Widget('w'); $m = new My_Widget; $o = new Old_Widget;
t(++$i . '[ids]', fn() => [$w->id, $m->id, $o->id]);
t(++$i . '[old ctor]', function () use ($o) { $o->Old_Widget(); return $o->id; });
$m->_register();
t(++$i . '[apply title]', fn() => apply_filters('widget_title', 'T', ['k' => 1], 'extra'));
t(++$i . '[apply none]', fn() => apply_filters('nothing', 'T', 1));
t(++$i . '[do init]', function () use ($m) { do_action('init', 'A', 'B'); return $m->log; });
t(++$i . '[do init noargs]', function () use ($m) { $m->log = []; do_action('init'); return $m->log; });
t(++$i . '[do init obj]', function () use ($m) { $m->log = []; do_action('init', [$m]); return count($m->log); });
t(++$i . '[ref array]', function () use ($m) { $q = new stdClass; do_action_ref_array('pre', [&$q, 2]); do_action_ref_array('pre', [$q]); return [$q->seen, array_slice($m->log, -2)]; });
t(++$i . '[apply pre]', function () { $q = new stdClass; $r = apply_filters('pre', $q, 1); return [$r === $q, $q->seen]; });
$o->_register();
t(++$i . '[apply title 2 widgets]', fn() => apply_filters('widget_title', 'T'));
t(++$i . '[walker]', fn() => (new Walker)->walk(['a', 'b'], 1, ['x' => 1], 9));
t(++$i . '[walker2]', fn() => (new Walker2)->walk(['a'], 2));
t(++$i . '[walker no args]', fn() => (new Walker2)->walk([], 0));
t(++$i . '[is_callable forms]', fn() => [is_callable([$m, 'title']), is_callable([$m, 'priv_init']), is_callable('My_Widget::sinit'), is_callable(['My_Widget', 'title']), is_callable([$m, 'parent::title']), is_callable('WP_Widget::title')]);
t(++$i . '[cuf parent::]', fn() => call_user_func([$m, 'parent::title'], 'T'));
t(++$i . '[cuf static name on instance method]', fn() => call_user_func(['WP_Widget', 'title'], 'T'));
t(++$i . '[has_filter-ish compare]', function () use ($m) { global $wp_filter; $n = 0; foreach ($wp_filter['widget_title']->cbs as $l) foreach ($l as $c) if ($c['f'] === [$m, 'title']) $n++; return $n; });
t(++$i . '[spl_object_id idx]', function () use ($m) { $a = [$m, 'title']; return is_string($a[1]) && is_object($a[0]) && spl_object_id($a[0]) === spl_object_id($m); });
class Plugin { private static $inst; public $n = 0; static function instance() { return self::$inst ??= new static; } private function __construct() { add_filter('the_content', [$this, 'content']); add_filter('the_content', [__CLASS__, 'scontent'], 20); add_filter('the_content', __CLASS__ . '::scontent', 30); add_filter('the_content', fn($c) => $c . static::class . ++$this->n, 40); add_filter('the_content', static fn($c) => $c . self::class, 50); add_filter('shutdown', [$this, '__destruct_hook']); }
  function content($c) { return "[$c]"; } static function scontent($c) { return $c . 's' . static::class; } function __call($n, $a) { return "magic:$n"; } static function __callStatic($n, $a) { return "smagic:$n"; } }
class PluginPro extends Plugin { }
t(++$i . '[plugin]', fn() => [get_class(PluginPro::instance()), get_class(Plugin::instance()), apply_filters('the_content', 'c')]);
t(++$i . '[plugin magic hook]', fn() => apply_filters('shutdown', 'v'));
t(++$i . '[plugin cuf magic]', fn() => [call_user_func([Plugin::instance(), 'zz'], 1), call_user_func(['Plugin', 'zz'], 1), call_user_func('Plugin::zz'), Plugin::instance()->zz(...)(), Plugin::zz(...)()]);
t(++$i . '[remove by identity]', function () { $f = Closure::fromCallable('strtoupper'); $g = Closure::fromCallable('strtoupper'); return [$f == $g, $f === $g, $f('a')]; });
t(++$i . '[old chain]', fn() => (new Old_Widget)->chain());
t(++$i . '[usort method]', function () use ($m) { $a = [3, 1, 2]; usort($a, [new Sorter, 'cmp']); $b = [3, 1, 2]; usort($b, ['Sorter', 'scmp']); $c = [3, 1, 2]; usort($c, 'Sorter::scmp'); uasort($c, (new Sorter)->cmp(...)); return [$a, $b, array_values($c)]; });
class Sorter { function cmp($a, $b) { return $a <=> $b; } static function scmp($a, $b) { return $b <=> $a; } }
