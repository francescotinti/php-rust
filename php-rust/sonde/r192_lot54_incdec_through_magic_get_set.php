<?php
class M { function __get($n) { echo "g "; return 1; } function __set($n, $v) { echo "s$v "; } }
$m = new M; $m->x++; ++$m->x; $m->x += 2; $m->x--; var_dump($m->x++);
class M2 { private $d = []; function __get($n) { echo "g "; return $this->d[$n] ?? 0; } function __set($n, $v) { echo "s$v "; $this->d[$n] = $v; } function __isset($n) { echo "i "; return isset($this->d[$n]); } }
$m = new M2; $m->x++; ++$m->x; var_dump($m->x++, $m->x);

class Mb { function __get($n) { echo "g "; return 1; } function __set($n, $v) { echo "s$v "; } }
function f() { $m = new Mb; $m->x++; echo "| "; ++$m->x; echo "| "; $m->y--; echo "| "; return $m->x++; } var_dump(f());
class N { public $decl = 1; function __get($n) { echo "g "; return 1; } function __set($n, $v) { echo "s$v "; } } $n = new N; $n->q++; unset($n->decl); $n->decl++; echo "\n";

class Pv { private $secret = 5; protected $prot = 1; public $pub = 1; function __get($n) { echo "get($n) "; return 10; } function __set($n, $v) { echo "set($n,$v) "; } function in() { $this->secret++; return $this->secret; } }
$p = new Pv; $p->secret++; $p->prot--; $p->pub++; var_dump($p->pub, $p->in());
class Go { function __get($n) { echo "get($n) "; return 3; } } $g = new Go; $g->k++; var_dump($g->k); $g->k++; var_dump($g->k);
class So { function __set($n, $v) { echo "set($n," . var_export($v, true) . ") "; } } $s = new So; @$s->k++; echo "\n";
class Rec { function __get($n) { echo "get "; return $this->$n ?? 0; } function __set($n, $v) { echo "set "; $this->$n = $v; $this->$n++; } } $r = new Rec; $r->z++; var_dump($r->z);
class Ar { private $d = ['a' => [1]]; function &__get($n) { echo "refget "; return $this->d[$n]; } function __set($n, $v) { echo "set "; $this->d[$n] = $v; } } $a = new Ar; $a->n++; var_dump($a->n); $a->s = "x"; $a->s++; var_dump($a->s);
class Ex { function __get($n) { throw new Exception("no $n"); } } try { (new Ex)->q++; } catch (Exception $e) { echo $e->getMessage(), "\n"; }
$dyn = 'x'; $m3 = new Mb; $m3->$dyn++; echo "\n"; $h = new stdClass; $h->o = new Mb; $h->o->x++; echo "\n";

