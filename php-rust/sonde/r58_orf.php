<?php
set_error_handler(function($n,$s,$f,$l){ echo "[$s@$l]"; return true; });
function t($l,$f){ echo "#$l "; try { echo json_encode($f()), "\n"; } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(),"\n"; } }
class AA implements ArrayAccess { public $d = []; function offsetExists($k): bool { return isset($this->d[$k]); } function &offsetGet($k): mixed { if (!isset($this->d[$k])) $this->d[$k] = null; return $this->d[$k]; } function offsetSet($k, $v): void { $this->d[$k] = $v; } function offsetUnset($k): void { unset($this->d[$k]); } }
class H { public $aa; public $ao; function __construct(){ $this->aa = new AA; $this->ao = new ArrayObject([1,2]); } }
t(1, function(){ $o = new ArrayObject([1, 2]); $x = &$o[0]; $x = 9; return (array)$o; });
t(2, function(){ $o = new AA; $x = &$o['k']; $x = 9; return $o->d; });
t(3, function(){ $h = new H; $x = &$h->aa['k']; $x = 5; return $h->aa->d; });
t(4, function(){ $h = new H; $x = &$h->ao[1]; $x = 5; return (array)$h->ao; });
t(5, function(){ $o = new AA; foreach ([1] as $o['z']) {} return $o->d; });
t(6, function(){ $o = new AA; $f = function(&$r){ $r = 4; }; $f($o['q']); return $o->d; });
t(7, function(){ $h = new H; $f = function(&$r){ $r = 4; }; $f($h->aa['q']); return $h->aa->d; });
t(8, function(){ $h = new H; $f = function(&$r){ $r = 4; }; $f($h->ao[0]); return (array)$h->ao; });
t(9, function(){ $o = new SplFixedArray(2); $x = &$o[0]; return 1; });
t(10, function(){ $h = new H; $h->aa['m']['n'] = 1; return [isset($h->aa['m']['n']), isset($h->ao[0]), isset($h->ao[7]), empty($h->ao[1]), isset($h->aa['zz']['n'])]; });
t(11, function(){ $o = new stdClass; $o->p = new stdClass; $f = function(&$r){ }; $f($o->p['k']); return 1; });
t(12, function(){ $o = new stdClass; $a = [&$o]; $x = &$a[0]['k']; return 1; });
t(13, function(){ $o = new stdClass; preg_match('/a/', 'a', $o['m']); return 1; });
t(14, function(){ $h = new H; return [isset($h->zz['a']), empty($h->zz['a']), isset($h->aa->d['a'])]; });
