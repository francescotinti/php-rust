<?php
set_error_handler(function($n,$s,$f,$l){ echo "[$n:$s@$l]"; return true; });
function t($l,$f){ echo "#$l "; try { echo json_encode($f()), "\n"; } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(),"\n"; } }
class RC { public function __construct(private readonly int $p = 1, protected readonly array $q = [1]) {} function __clone() { $this->p = 2; $this->q = [2]; } function g() { return [$this->p, $this->q]; } function twice() { $c = clone $this; $c->p = 3; return $c; } }
class RD extends RC { function __clone() { parent::__clone(); } }
t(1, function(){ $a = new RC; $b = clone $a; return [$a->g(), $b->g()]; });
t(2, function(){ return (new RC)->twice()->g(); });
t(3, function(){ $b = clone new RD; return $b->g(); });
t(4, function(){ $e = new RuntimeException('x'); return clone $e; });
t(5, function(){ $e = new class('x') extends Exception {}; return clone $e; });
t(6, function(){ $e = new Error('x'); return clone($e, []); });
