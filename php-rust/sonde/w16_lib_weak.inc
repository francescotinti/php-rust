<?php
function wk_fs(float|string $x){ return d($x); }
function wk_ref(float|string &$x){}
function wk_ret(): float|string { return 5; }
function wk_set(A $o,$v){ $o->fs=$v; return d($o->fs); }
function wk_call(callable $f,$v){ return $f($v); }
function wk_bind(A $o, A $q){ $q->if=1; $o->fs=&$q->if; }
class WK{ public float|string $p="a"; function set($v){ $this->p=$v; return d($this->p);} }
