<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
class A{ public float|string $fs=1.5; public int $i=1; public ?int $ni=1; public float|bool $fb=false; public string $s="a"; public int|string $is=1; public A|float|null $af=null; }
function br(float|string &$x){return $x;} function br2(float|A|null &$x){return $x;} function setr(&$r,$v){$r=$v;}
t(function(){$o=new A;$o->i=&$o->fs;return 0;}); t(function(){$o=new A;$o->fs=2.0;$r=&$o->i;$o->i=7;return $r;});
t(function(){$o=new A;$o->i=3;$r=&$o->i;$p=new A;$p->af=&$r;$r=5;return [$o->i,$p->af];});
t(function(){$o=new A;$r=&$o->i;$p=new A;$p->af=4.0; try{$p->af=&$r;}catch(Throwable $e){return get_class($e).':'.$e->getMessage();} $r=5;return [$o->i,$p->af];});
t(function(){$o=new A;br($o->i);return $o->i;}); t(function(){$o=new A;br($o->ni);return $o->ni;}); t(function(){$o=new A;br($o->is);return $o->is;});
t(function(){$o=new A;br2($o->i);return $o->i;}); t(function(){$o=new A;br($o->fs);return $o->fs;}); t(function(){$o=new A;br($o->s);return $o->s;});
t(function(){$o=new A;setr($o->fs,5);return $o->fs;}); t(function(){$o=new A;setr($o->fb,5);return $o->fb;}); t(function(){$o=new A;setr($o->af,5);return $o->af;});
t(function(){$o=new A;setr($o->fs,true);return $o->fs;}); t(function(){$o=new A;$a=[&$o->fs];$a[0]=5;return $o->fs;}); t(function(){$o=new A;foreach([5] as $v){$r=&$o->fs;$r=$v;}return $o->fs;});
t(function(){$o=new A;$r=&$o->fs;$r++;return $o->fs;}); t(function(){$o=new A;$r=&$o->fs;$r=1;$r+=1;return $o->fs;}); t(function(){$o=new A;$r=&$o->af;$r=PHP_INT_MAX;return $o->af;});
t(function(){$o=new A;preg_match('/a/','a',$o->fs);return $o->fs;}); t(function(){$o=new A;$o->fs="5";settype($o->fs,"integer");return $o->fs;});
t(function(){$o=new A;$v=5;br($v);return gettype($v);}); t(function(){$o=new A;$r=&$o->i;br($r);return $o->i;});
t(function(){$o=new A;$f=function()use(&$o){ $r=&$o->fb; $r=2; }; $f(); return $o->fb;}); t(function(){$o=new A;[$o->fs,$o->fb]=[1,2];$x=&$o->fs;[$x]=[9];return $o->fs;});
