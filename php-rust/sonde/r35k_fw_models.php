<?php
namespace {
set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
function cc($f) { if (!$f instanceof Closure) return json_encode($f); $r = new ReflectionFunction($f); return $r->getName() . '|' . ($r->getClosureCalledClass()?->name ?? 'null') . '/' . ($r->getClosureScopeClass()?->name ?? 'null') . '/' . ($r->getClosureThis() ? get_class($r->getClosureThis()) : 'null') . '/' . json_encode($r->isStatic()); }
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }
}

namespace App\Models { 
  interface Arrayable { const DEF = 'd'; static function make(...$a); }
  trait Boots { static $booted = []; static function boot() { static::$booted[static::class] = (static::$booted[static::class] ?? 0) + 1; return static::class; } function tap($f) { $f($this); return $this; } static function resolver() { return static fn($x) => static::class . ':' . $x; } function me() { return fn() => [static::class, self::class, get_class($this)]; } function cb() { return [$this, 'hid']; } private function hid() { return 'hid' . self::class; } function fcc() { return $this->hid(...); } }
  abstract class Model implements Arrayable { use Boots; protected static $inst = []; protected $attrs = []; static function sfcc() { return static::boot(...); } function selfcc() { return self::hid(...); }
    static function make(...$a) { return new static(...$a); } function __construct($a = []) { $this->attrs = $a; static::$inst[static::class][] = $this; }
    static function __callStatic($m, $a) { return (new static)->$m(...$a); } function __call($m, $a) { if (str_starts_with($m, 'where')) return [static::class, $m, $a]; throw new \BadMethodCallException(sprintf('Call to undefined method %s::%s()', static::class, $m)); }
    static function count() { return count(static::$inst[static::class] ?? []); } function scope() { return Model::count() . '/' . self::count() . '/' . static::count() . '/' . parent_count($this); }
    function __get($k) { return $this->attrs[$k] ?? null; } static function query() { return [static::class, get_called_class()]; } function newQuery() { return Model::query(); } function sq() { return static::query(); } function fq() { return [self::query(...)(), static::query(...)(), Model::query(...)(), $this->query(...)()]; } }
  function parent_count($o) { return \count(Model::$booted); }
  class User extends Model { function posts() { return Post::query(); } function ownQ() { return User::query(); } function modelWho() { return Model::who(); } function who() { return 'User.who/' . static::class; } function viaParentName() { return Model::scope2(); } }
  class Admin extends User { function who() { return 'Admin.who'; } }
  class Post extends Model { }
}
namespace { use App\Models\{User, Admin, Post, Model};
$i = 0;
t(++$i . '[make]', fn() => [get_class(User::make(['a' => 1])), User::make(['a' => 1])->a, Admin::make()->zz]);
t(++$i . '[boot]', fn() => [User::boot(), Admin::boot(), Post::boot(), Admin::boot(), User::$booted]);
t(++$i . '[counts]', fn() => [User::count(), Admin::count(), Post::count()]);
t(++$i . '[scope]', fn() => (new Admin)->scope());
t(++$i . '[where static]', fn() => User::whereName('x'));
t(++$i . '[where inst]', fn() => (new Admin)->whereId(1, 2));
t(++$i . '[bad call]', fn() => (new Admin)->nope());
t(++$i . '[bad static call]', fn() => Post::nope());
t(++$i . '[queries]', fn() => [(new Admin)->posts(), (new Admin)->ownQ(), (new Admin)->newQuery(), (new Admin)->sq()]);
t(++$i . '[fq]', fn() => (new Admin)->fq());
t(++$i . '[modelWho]', fn() => (new Admin)->modelWho());
t(++$i . '[viaParentName]', fn() => (new Admin)->viaParentName());
t(++$i . '[resolver]', fn() => [User::resolver()('a'), Admin::resolver()('b'), cc(Admin::resolver())]);
t(++$i . '[me]', fn() => [(new Admin)->me()(), cc((new Admin)->me())]);
t(++$i . '[cb private array]', fn() => call_user_func((new Admin)->cb()));
t(++$i . '[cb is_callable]', fn() => is_callable((new Admin)->cb()));
t(++$i . '[fcc]', fn() => [(new Admin)->fcc()(), cc((new Admin)->fcc())]);
t(++$i . '[sfcc]', fn() => [Admin::sfcc()(), cc(Admin::sfcc()), cc(User::sfcc())]);
t(++$i . '[selfcc]', fn() => [(new Admin)->selfcc()(), cc((new Admin)->selfcc())]);
t(++$i . '[tap]', fn() => get_class((new Admin)->tap(fn($m) => $m->x)->tap('get_class')->tap(get_class(...))));
t(++$i . '[fcc static magic]', fn() => [User::whereX(...)(1), cc(User::whereX(...))]);
t(++$i . '[fcc inst magic]', fn() => [(new Admin)->whereY(...)(1), cc((new Admin)->whereY(...))]);
t(++$i . '[cuf static magic]', fn() => [call_user_func('App\\Models\\User::whereZ', 1), call_user_func([Admin::class, 'whereZ']), call_user_func_array([new Admin, 'whereQ'], ['k' => 1])]);
t(++$i . '[cuf static named to magic]', fn() => call_user_func_array([Admin::class, 'whereZ'], ['a' => 1, 'b' => 2]));
t(++$i . '[map static make]', fn() => array_map(fn($o) => get_class($o), array_map([Admin::class, 'make'], [[1], [2]])));
t(++$i . '[map str make]', fn() => array_map('get_class', array_map('App\\Models\\Post::make', [[1]])));
t(++$i . '[map fcc make]', fn() => array_map('get_class', array_map(Admin::make(...), [[1]])));
t(++$i . '[iface const]', fn() => [User::DEF, Admin::make()::DEF, \App\Models\Arrayable::DEF]);
t(++$i . '[rm getClosure ns]', function () { $c = (new ReflectionMethod(Admin::class, 'hid'))->getClosure(new Admin); return [cc($c), $c()]; });
t(++$i . '[rm getClosure ns static]', function () { $c = (new ReflectionMethod('\\App\\Models\\Admin', 'boot'))->getClosure(); return [cc($c), $c()]; });
t(++$i . '[rm getClosure ns query]', function () { $c = (new ReflectionMethod(Admin::class, 'query'))->getClosure(new Admin); return [cc($c), $c()]; });
t(++$i . '[rm getClosure __callStatic]', function () { $c = (new ReflectionMethod(Admin::class, '__callStatic'))->getClosure(); return [cc($c), $c('whereA', [1])]; });
t(++$i . '[rm getClosure __call]', function () { $c = (new ReflectionMethod(Admin::class, '__call'))->getClosure(new Admin); return [cc($c), $c('whereA', [1])]; });
t(++$i . '[rm getClosure ctor]', function () { $o = new Admin; $c = (new ReflectionClass($o))->getConstructor()->getClosure($o); $c(['z' => 1]); return [cc($c), $o->z, Admin::count()]; });
}
