<?php
function t($l,$f){ echo "#$l "; try{ echo json_encode($f()),"\n"; }catch(\Throwable $e){ echo get_class($e),': ',$e->getMessage(),"\n"; } }

class Container { private $b=[]; private static $inst; static function i(){ return static::$inst ??= new static; }
  function bind($k, Closure $f){ $this->b[$k] = $f->bindTo($this, static::class); return $this; }
  function make($k, ...$a){ return ($this->b[$k])(...$a); }
  function call($cb, array $p = []){ return call_user_func_array($cb, $p); }
  private function secret(){ return 'sec'; } }
class App extends Container { protected $name='app'; }
trait Macroable { protected static $macros=[]; static function macro($n, $f){ static::$macros[$n]=$f; }
  function __call($m,$a){ $f = static::$macros[$m] ?? throw new BadMethodCallException("no $m"); if ($f instanceof Closure) { $f = $f->bindTo($this, static::class); } return $f(...$a); }
  static function __callStatic($m,$a){ $f = static::$macros[$m] ?? throw new BadMethodCallException("no $m"); if ($f instanceof Closure) { $f = $f->bindTo(null, static::class); } return $f(...$a); } }
class Str { use Macroable; private $v='pv'; private static $sv='psv'; }
class Coll { use Macroable; protected $items=[1,2,3]; function map(callable $f){ return array_map($f, $this->items); } }
class Pipeline { function __construct(private array $pipes){} function then(Closure $dest){ return array_reduce(array_reverse($this->pipes), fn($next,$pipe)=> fn($x)=> $pipe($x,$next), $dest); } }
class Ev { private $l=[]; function on($e, callable $cb){ $this->l[$e][] = $cb; } function fire($e, ...$a){ $r=[]; foreach($this->l[$e] ?? [] as $cb){ $r[] = $cb(...$a); } return $r; } }
class Sub { public $log=[]; function onA($x){ return "A$x"; } static function onS($x){ return "S$x"; } private function onP($x){ return "P$x"; } function reg(Ev $e){ $e->on('a', [$this,'onA']); $e->on('a', $this->onP(...)); $e->on('a', Closure::fromCallable([$this,'onP'])); $e->on('a', static::onS(...)); $e->on('a', self::onS(...)); $e->on('a', 'Sub::onS'); $e->on('a', [static::class,'onS']); $e->on('a', fn($x)=> $this->onP($x)); } }
class Ent { private $id=7; protected $name='n'; public $pub='p'; private ?Ent $rel=null; }
class EntChild extends Ent { private $id=70; private $own='o'; }
abstract class Model { protected static $booted=[]; static function boot(){ static::$booted[static::class] = true; return array_keys(static::$booted); } function newQ(){ return static::class.':q'; } static function __callStatic($m,$a){ return (new static)->$m(...$a); } function __call($m,$a){ return static::class."->$m(".implode(',',$a).")"; } }
class User extends Model { function scopeActive($q){ return "active:$q"; } }
class Post extends Model {}
t(1, fn()=> Container::i()->bind('x', function($a){ return [$a, $this->secret(), static::class, get_class($this)]; })->make('x', 1));
t(2, fn()=> App::i()->bind('x', function(){ return [$this->name, static::class]; })->make('x'));
t(3, fn()=> App::i()->bind('y', fn()=> $this->secret())->make('y'));
t(4, fn()=> App::i()->call(fn($a,$b)=> $a.$b, ['b'=>'B','a'=>'A']));
t(5, fn()=> App::i()->call([new Sub,'onA'], ['x'=>1]));
t(6, fn()=> App::i()->call('Sub::onS', ['x'=>1]));
t(7, function(){ Str::macro('up', function($s){ return strtoupper($s).$this->v.static::$sv; }); return (new Str)->up('a'); });
t(8, function(){ Str::macro('st', function($s){ return $s.static::$sv.self::class; }); return Str::st('a'); });
t(9, function(){ Str::macro('ar', fn($s)=> $s.self::$sv); return [Str::ar('a'), (new Str)->ar('b')]; });
t(10, function(){ Str::macro('sf', static fn($s)=> $s.'!'); return (new Str)->sf('a'); });
t(11, function(){ Str::macro('sf2', static function($s){ return $s.'!'; }); return [@(new Str)->sf2('a') , 1]; });
t(12, function(){ Str::macro('fn', 'strtoupper'); return [Str::fn('a'), (new Str)->fn('b')]; });
t(13, function(){ Coll::macro('sum', function(){ return array_sum($this->items); }); return (new Coll)->sum(); });
t(14, function(){ Coll::macro('dbl', function(){ return $this->map(fn($i)=> $i*2); }); return (new Coll)->dbl(); });
t(15, function(){ Coll::macro('mc', (new Sub)->onA(...)); return (new Coll)->mc(5); });
t(16, function(){ Coll::macro('ms', Sub::onS(...)); return [@(new Coll)->ms(5), 1]; });
t(17, fn()=> (new Coll)->nope());
t(18, fn()=> (new Pipeline([fn($x,$n)=> $n($x+1), fn($x,$n)=> $n($x*2), fn($x,$n)=> $n($x-3)]))->then(fn($x)=> "r$x")(5));
t(19, function(){ $e = new Ev; (new Sub)->reg($e); return $e->fire('a', 1); });
t(20, function(){ $h = fn($o)=> (function(){ return get_object_vars($this); })->call($o); return [$h(new Ent), $h(new EntChild)]; });
t(21, function(){ $r = Closure::bind(function($o){ return $o->id; }, null, Ent::class); return [$r(new Ent), $r(new EntChild)]; });
t(22, function(){ $r = Closure::bind(fn($o)=> $o->id, null, EntChild::class); return [$r(new EntChild)]; });
t(23, function(){ $o = new EntChild; $w = function($k,$v){ $this->$k = $v; return $this; }; $w->call($o,'own','O2'); Closure::bind($w, $o, Ent::class)('id', 8); return (array)$o === [] ? 0 : array_values((array)$o); });
t(24, function(){ $o = new Ent; $set = (fn($v)=> $this->rel = $v)->bindTo($o, $o); $set(new EntChild); return (fn()=> get_class($this->rel))->call($o); });
t(25, function(){ $o = new Ent; return (fn()=> $this->rel = 'str')->call($o); });
t(26, fn()=> [User::boot(), Post::boot()]);
t(27, fn()=> [User::newQ(), User::scopeActive('q'), Post::where('a',1), (new User)->where('b')]);
t(28, fn()=> array_map([User::class,'newQ'], [1]) );
t(29, fn()=> array_map(User::newQ(...), [1]) );
t(30, fn()=> call_user_func_array([new User,'scopeActive'], ['q'=>'Z']));
t(31, fn()=> call_user_func_array('User::find', ['id'=>3]));
t(32, function(){ $f = (new User)->whatever(...); return [$f(1,2), (new ReflectionFunction($f))->getName()]; });
t(33, function(){ $f = User::whatever(...); return [$f(1,2)]; });
t(34, function(){ $f = Closure::fromCallable([new User,'dyn']); return $f('x'); });
t(35, function(){ $f = Closure::fromCallable('User::dyn'); return $f('x'); });
t(36, function(){ $hooks=[]; $add = function($tag, $cb) use(&$hooks){ $hooks[$tag][] = $cb; }; $s = new Sub; $add('init', [$s,'onA']); $add('init', 'Sub::onS'); $add('init', [Sub::class,'onS']); $add('init', Closure::fromCallable([$s,'onA'])); $r=[]; foreach($hooks['init'] as $cb){ $r[] = call_user_func_array($cb, [1]); } return $r; });
t(37, function(){ $s = new Sub; $c = Closure::fromCallable([$s,'onA']); $c2 = $c->bindTo(new Sub); return [$c2 instanceof Closure, $c2(3)]; });
t(38, function(){ $s = new Sub; $c = Closure::fromCallable([$s,'onA']); return [@$c->bindTo(new Ev), @$c->bindTo(null), @$c->bindTo($s, Ev::class)]; });
t(39, function(){ $c = function(){ return isset($this->pub) ? $this->pub : 'none'; }; return [$c->call(new Ent), Closure::bind($c, new EntChild, null)()]; });
t(40, function(){ $proxy = new class { public $t; function __call($m,$a){ return ($this->t)->$m(...$a); } }; $proxy->t = new User; return [$proxy->newQ(), $proxy->zz(1)]; });
