<?php
class Plain { public $a = 1; public int $t = 5; public ?int $n = null; private $priv = 3; public readonly int $ro; function __construct() { $this->ro = 1; } function p() { return $this->priv++; } }
$p = new Plain; var_dump($p->a++, ++$p->a, $p->t--, --$p->t, $p->n++, $p->p(), $p->p(), empty($p->a), empty($p->n), isset($p->n), empty($p->zz), isset($p->t));
try { $p->ro++; } catch (Error $e) { echo $e->getMessage(), "\n"; }
class Mg { private $d = ['x' => 0]; function __get($n) { echo "__get $n\n"; return $this->d[$n] ?? null; } function __set($n, $v) { echo "__set $n\n"; $this->d[$n] = $v; } function __isset($n) { echo "__isset $n\n"; return isset($this->d[$n]); } }
$m = new Mg; var_dump($m->x++, empty($m->x), empty($m->y), isset($m->x));
class In { public int $c = 0 { get { return $this->c; } set { $this->c = $value; } } function bump() { return ++$this->c; }
  public int $self = 0 { get { $this->self++; return $this->self; } } public $lazy { get => $this->lazy ??= 7; } }
$i = new In; var_dump($i->bump(), $i->c++, $i->c, $i->self, $i->self, empty($i->lazy), $i->lazy);
class Base { public $h = 1 { get { echo "base get\n"; return $this->h; } set { echo "base set\n"; $this->h = $value; } } }
class Kid extends Base { public $h = 1 { get { echo "kid get\n"; return parent::$h::get() + 10; } } }
$k = new Kid; var_dump($k->h++, $k->h, empty($k->h)); $rp = new ReflectionProperty('Base', 'h'); var_dump($rp->getValue($k)); $rp->setValue($k, 5); var_dump($rp->getRawValue($k));
$u = new Plain; unset($u->a); var_dump(empty($u->a), isset($u->a)); $std = new stdClass; var_dump(empty($std->q), @$std->q++, $std->q);
function byv($o) { return empty($o->a) ? 'e' : 'n'; } echo byv($p), byv($m), byv(new Kid), "\n";
