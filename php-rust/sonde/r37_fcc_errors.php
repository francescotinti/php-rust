<?php
$GLOBALS['n']=0;
function t($f){ $n=++$GLOBALS['n']; echo "#$n "; try{ echo json_encode($f()),"\n"; }catch(\Throwable $e){ echo get_class($e),': ',$e->getMessage(),"\n"; } }
class Svc { private function pv(){ return 'pv'; } protected function pr(){ return 'pr'; } function pub(){ return 'pub'; } static function st(){ return static::class; }
 function mk_pv(){ return $this->pv(...); } function mks_pv(){ return self::pv(...); } function mkst_pv(){ return static::pv(...); } static function smk_pv(){ return static::pv(...); }
 function mk_pr(){ return $this->pr(...); } function mks_pr(){ return self::pr(...); } function mkst_pr(){ return static::pr(...); } static function smk_pr(){ return static::pr(...); }
 function mk_pub(){ return $this->pub(...); } function mks_pub(){ return self::pub(...); } function mkst_pub(){ return static::pub(...); } static function smk_pub(){ return static::pub(...); }
 function mk_st(){ return $this->st(...); } function mks_st(){ return self::st(...); } function mkst_st(){ return static::st(...); } static function smk_st(){ return static::st(...); }
 function mk_nope(){ return $this->nope(...); } function mks_nope(){ return self::nope(...); } function mkst_nope(){ return static::nope(...); } static function smk_nope(){ return static::nope(...); }
 function arr($n){ return Closure::fromCallable([$this, $n]); } function str($n){ return Closure::fromCallable(self::class . '::' . $n); } }
class Kid extends Svc { static function st(){ return 'kid'; }
 function kmk_pv(){ return $this->pv(...); } function kn_pv(){ return Svc::pv(...); }
 function kmk_pr(){ return $this->pr(...); } function kn_pr(){ return Svc::pr(...); }
 function kmk_pub(){ return $this->pub(...); } function kn_pub(){ return Svc::pub(...); }
 function kmk_st(){ return $this->st(...); } function kn_st(){ return Svc::st(...); }
 function kmk_nope(){ return $this->nope(...); } function kn_nope(){ return Svc::nope(...); } }
class Mag { function __call($n, $a){ return "c:$n"; } static function __callStatic($n, $a){ return "s:$n"; } function mk(){ return [$this->zz(...)(), self::zz(...)(), static::zz(...)(), Mag::zz(...)()]; } static function smk(){ return [self::zz(...)(), static::zz(...)(), Mag::zz(...)()]; } }
enum En { case A; function l(){ return $this->name; } static function s(){ return 'En.s'; } function mk(){ return [$this->l(...)(), self::s(...)(), static::s(...)()]; } }
interface If1 { static function make(); }
abstract class Ab implements If1 { static function make(){ return static::build(...)(); } abstract static function build(); }
class Co extends Ab { static function build(){ return 'built'; } }
function e($f){ t(function () use ($f) { try { $r = $f(); return $r instanceof Closure ? $r() : $r; } catch (Throwable $e) { return get_class($e) . ':' . $e->getMessage(); } }); }
$s = new Svc; $k = new Kid;
e(fn() => $s->mk_pv()); e(fn() => $s->mks_pv()); e(fn() => $s->mkst_pv()); e(fn() => $k->mk_pv()); e(fn() => $k->mkst_pv()); e(fn() => $k->kmk_pv()); e(fn() => $k->kn_pv());
e(fn() => $s->arr('pv')); e(fn() => $s->str('pv')); e(fn() => Svc::smk_pv()); e(fn() => Kid::smk_pv()); e(fn() => $s->pv(...)); e(fn() => [$k, 'pv'](...));
e(fn() => Closure::fromCallable([$k, 'pv'])); e(fn() => 'Svc::pv'(...)); e(fn() => $k::pv(...)); e(fn() => is_callable([$s, 'pv']));
e(fn() => $s->mk_pr()); e(fn() => $s->mks_pr()); e(fn() => $s->mkst_pr()); e(fn() => $k->mk_pr()); e(fn() => $k->mkst_pr()); e(fn() => $k->kmk_pr()); e(fn() => $k->kn_pr());
e(fn() => $s->arr('pr')); e(fn() => $s->str('pr')); e(fn() => Svc::smk_pr()); e(fn() => Kid::smk_pr()); e(fn() => $s->pr(...)); e(fn() => [$k, 'pr'](...));
e(fn() => Closure::fromCallable([$k, 'pr'])); e(fn() => 'Svc::pr'(...)); e(fn() => $k::pr(...)); e(fn() => is_callable([$s, 'pr']));
e(fn() => $s->mk_pub()); e(fn() => $s->mks_pub()); e(fn() => $s->mkst_pub()); e(fn() => $k->mk_pub()); e(fn() => $k->mkst_pub()); e(fn() => $k->kmk_pub()); e(fn() => $k->kn_pub());
e(fn() => $s->arr('pub')); e(fn() => $s->str('pub')); e(fn() => Svc::smk_pub()); e(fn() => Kid::smk_pub()); e(fn() => $s->pub(...)); e(fn() => [$k, 'pub'](...));
e(fn() => Closure::fromCallable([$k, 'pub'])); e(fn() => 'Svc::pub'(...)); e(fn() => $k::pub(...)); e(fn() => is_callable([$s, 'pub']));
e(fn() => $s->mk_st()); e(fn() => $s->mks_st()); e(fn() => $s->mkst_st()); e(fn() => $k->mk_st()); e(fn() => $k->mkst_st()); e(fn() => $k->kmk_st()); e(fn() => $k->kn_st());
e(fn() => $s->arr('st')); e(fn() => $s->str('st')); e(fn() => Svc::smk_st()); e(fn() => Kid::smk_st()); e(fn() => $s->st(...)); e(fn() => [$k, 'st'](...));
e(fn() => Closure::fromCallable([$k, 'st'])); e(fn() => 'Svc::st'(...)); e(fn() => $k::st(...)); e(fn() => is_callable([$s, 'st']));
e(fn() => $s->mk_nope()); e(fn() => $s->mks_nope()); e(fn() => $s->mkst_nope()); e(fn() => $k->mk_nope()); e(fn() => $k->mkst_nope()); e(fn() => $k->kmk_nope()); e(fn() => $k->kn_nope());
e(fn() => $s->arr('nope')); e(fn() => $s->str('nope')); e(fn() => Svc::smk_nope()); e(fn() => Kid::smk_nope()); e(fn() => $s->nope(...)); e(fn() => [$k, 'nope'](...));
e(fn() => Closure::fromCallable([$k, 'nope'])); e(fn() => 'Svc::nope'(...)); e(fn() => $k::nope(...)); e(fn() => is_callable([$s, 'nope']));
e(fn() => (new Mag)->mk());
e(fn() => Mag::smk());
e(fn() => En::A->mk());
e(fn() => Co::make());
e(fn() => array_map($s->pub(...), [1]));
e(function () { $a = [2, 1]; usort($a, (new class { static function cmp($x, $y){ return $x <=> $y; } function go(){ return static::cmp(...); } })->go()); return $a; });
e(fn() => Closure::fromCallable('Svc::st', 1));
e(fn() => Closure::fromCallable());
e(fn() => (new ReflectionFunction($k->mk_pub()))->getName());
e(fn() => 'strlen'(...)('abcd'));
e(fn() => $s(...));
