<?php
set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
function cc($f) { $r = new ReflectionFunction($f); return ($r->getClosureCalledClass()?->name ?? 'null') . '/' . ($r->getClosureScopeClass()?->name ?? 'null') . '/' . ($r->getClosureThis() ? get_class($r->getClosureThis()) : 'null') . '/' . json_encode($r->isStatic()); }
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }

class P { static function sm() { return static::class; } function im() { return static::class; } static function mk() { return fn() => static::class; } static function mks() { return static fn() => static::class; }
  function imk() { return fn() => static::class; } function imks() { return static fn() => static::class; } function imf() { return function () { return static::class . '/' . get_called_class() . '/' . self::class; }; }
  static function smf() { return function () { return static::class . '/' . get_called_class() . '/' . self::class; }; }
  static function gen() { yield fn() => static::class; } function igen() { yield fn() => static::class; }
  function viaStatic() { return static::mk(); } function viaSelf() { return self::mk(); } function viaP() { return P::mk(); } function viaThis() { return $this->mk(); } function viaK() { return K::mk(); }
}
trait T { static function tmk() { return fn() => static::class; } function timk() { return function () { return static::class; }; } }
class K extends P { use T; } class L extends K {} class U { }
$k = new K; $l = new L; $u = new U; $i = 0;
foreach (['K::mk()' => K::mk(), 'K::mks()' => K::mks(), '$l->imk()' => $l->imk(), '$l->imks()' => $l->imks(), '$l->imf()' => $l->imf(), 'L::smf()' => L::smf(), '$l->smf()' => $l->smf(),
  'gen' => L::gen()->current(), 'igen' => $l->igen()->current(), 'viaStatic' => $l->viaStatic(), 'viaSelf' => $l->viaSelf(), 'viaP' => $l->viaP(), 'viaThis' => $l->viaThis(), 'viaK' => $l->viaK(),
  'tmk' => L::tmk(), 'timk' => $l->timk(), '$l->mk()' => $l->mk()] as $n => $f) {
  $i++;
  t("{$i}a", fn() => cc($f)); t("{$i}b", fn() => $f());
  t("{$i}c", fn() => cc($f->bindTo(null))); t("{$i}d", fn() => cc($f->bindTo($k))); t("{$i}e", fn() => cc($f->bindTo($l, K::class))); t("{$i}f", fn() => cc($f->bindTo(null, L::class)));
  t("{$i}g", fn() => cc($f->bindTo($u, U::class))); t("{$i}h", fn() => cc($f->bindTo(null, 'static'))); t("{$i}i", fn() => cc(Closure::bind($f, $k, 'static')));
  t("{$i}j", fn() => ($f->bindTo($k) ?? fn() => 'nil')()); t("{$i}k", fn() => ($f->bindTo(null, L::class) ?? fn() => 'nil')()); t("{$i}l", fn() => ($f->bindTo($l, K::class) ?? fn() => 'nil')());
  t("{$i}m", fn() => $f->call($l)); t("{$i}n", fn() => ($f->bindTo(null) ?? fn() => 'nil')()); t("{$i}o", fn() => cc(Closure::fromCallable($f)));
}
