<?php
class P { public $w; public $n = 0;
  function __destruct(){ echo "[d", $this->n, "]"; }
  function ser(){ return unserialize(serialize($this))->w; }
  function ser2(){ $o = unserialize(serialize($this)); return $o->w; }
  function __wakeup(){ $this->w = 'w'; $this->n = 9; }
  function cl(){ $c = clone $this; return $c->w; }
  function __clone(){ $this->w = 'c'; $this->n = 7; }
  function tmp(){ return (clone $this)->w; }
  function mk(){ return (new P)->w; }
  function us(){ return unserialize('O:1:"P":2:{s:1:"w";N;s:1:"n";i:3;}')->n; }
}
function t($l, callable $f){ echo "#$l "; try { $r = $f(); echo json_encode($r), "\n"; } catch (\Throwable $e) { echo get_class($e), "\n"; } }
foreach (['ser','ser2','cl','tmp','mk','us'] as $m) t($m, fn() => (new P)->$m());
t('direct', function(){ return unserialize(serialize(new P))->w; });
t('direct2', function(){ $s = serialize(new P); echo "|"; $r = unserialize($s)->w; echo "|"; return $r; });
echo "end\n";
