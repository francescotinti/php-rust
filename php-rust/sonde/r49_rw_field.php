<?php
set_error_handler(function($n,$s,$f,$l){ echo "[$s@$l]"; return true; });
function t($l,$f){ echo "#$l "; try{$r=json_encode($f());}catch(\Throwable $e){$r=get_class($e).': '.$e->getMessage();} echo $r,"\n"; }
t(1, fn() => $GLOBALS['nope']);
t(2, fn() => $GLOBALS['nope2']['k']);
t(3, fn() => $GLOBALS['g3']++);
t(4, fn() => $GLOBALS['g4'] .= 'x');
t(5, fn() => $GLOBALS['g5'] += 1);
t(6, fn() => $GLOBALS['g6']['k']++);
t(7, fn() => $GLOBALS['g7']['k'] .= 'x');
t(8, fn() => --$GLOBALS['g8']);
t(9, fn() => $GLOBALS['g9'] ??= 3);
t(10, fn() => isset($GLOBALS['g10']));
t(11, function(){ $n = null; return $n->p++; });
t(12, function(){ $n = null; return $n->p .= 'x'; });
t(13, function(){ $n = null; return $n->p += 1; });
t(14, function(){ return $u->p += 1; });
t(15, function(){ return ++$u->p; });
t(16, function(){ $n = 5; return $n->p++; });
t(17, function(){ $n = 's'; return $n->p .= 'x'; });
t(18, function(){ $o = new stdClass; return $o->p++; });
t(19, function(){ $o = new stdClass; return $o->p .= 'x'; });
t(20, function(){ $o = new stdClass; return $o->p['k']++; });
t(21, function(){ $o = new stdClass; return $o->p['k'] .= 'x'; });
t(22, function(){ $o = new stdClass; $o->a = ['h'=>1]; return [$o->a['no']++, $o->a['no2'] .= 'x', $o->a['no3'] += 2, $o->a['h']++, $o->a['x']['y']++]; });
t(23, function(){ $o = new stdClass; $o->q = new stdClass; return [$o->q->r++, $o->q->s .= 'x', $o->q->t['k']++]; });
t(24, function(){ return $u->a['k']++; });
t(25, function(){ return $u->a->b++; });
t(26, function(){ $n = null; return $n->a['k'] .= 'x'; });
t(27, function(){ $a = []; return $a['o']->p++; });
t(28, function(){ $a = ['o' => new stdClass]; return [$a['o']->p++, $a['o']->q['k']++, $a['z']['o']++]; });
class S { static $a = []; static $n; public $arr = []; public ?array $t = null; function m(){ return [$this->arr['k']++, $this->t['k']++, $this->arr['a']['b'] .= 'x']; } }
t(29, fn() => [S::$a['k']++, S::$a['j'] .= 'x', S::$n['z']++, S::$n['w']['v'] += 1]);
t(30, fn() => (new S)->m());
