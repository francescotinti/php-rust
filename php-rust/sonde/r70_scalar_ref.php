<?php
function rr(&$a){ $a = 5; }
function t($f){try{$r=$f();echo "ok ",json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
t(function(){$x=1; rr($x[0]); return $x;});
t(function(){$x='str'; rr($x[0]); return $x;});
t(function(){$x=''; rr($x[0]); return $x;});
t(function(){$x=null; rr($x[0]); return $x;});
t(function(){$x=true; rr($x[0]); return $x;});
t(function(){$x=1.5; rr($x['k']['j']); return $x;});
t(function(){$x=[1]; rr($x[0][1]); return $x;});
t(function(){$x=['a'=>'s']; rr($x['a'][0]); return $x;});
t(function(){$x=1; rr($x[]); return $x;});
t(function(){$x='s'; rr($x[]); return $x;});
t(function(){$x=1; $r=&$x[0]; return $x;});
t(function(){$x='ab'; $r=&$x[1]; return $x;});
t(function(){$x=5; foreach ($x[0] as &$v) {} return $x;});
t(function(){$x=2; $y=[&$x['k']]; return $x;});
t(function(){$o=new stdClass; $o->p=3; rr($o->p[0]); return $o->p;});
t(function(){$x=1; $f=function() use (&$x) { rr($x[2]); }; $f(); return $x;});
t(function(){$x=new ArrayObject([1]); rr($x[0]); return count($x);});
t(function(){$x=7; preg_match('/a/', 'a', $x[0]); return $x;});
t(function(){$x=7; $c='rr'; $c($x[1]); return $x;});
t(function(){static $s=4; rr($s[0]); return $s;});
t(function(){$x=1; $x[0][1] = &$x; return 1;});
t(function(){$x=1; global $gq; $gq=9; rr($gq[0]); return $gq;});
