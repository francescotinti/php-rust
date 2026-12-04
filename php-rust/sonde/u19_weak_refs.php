<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
class A{ public float|string $fs=1.5; public int $i=1; public float|bool $fb=false; public A|float|null $af=null; public int|string $is=1; }
function br(float|string &$x){return $x;} function br3(int|float &$x){return $x;}
t(function(){$o=new A;$r=&$o->i;$p=new A;$p->af=&$r;$r=5;return [$o->i,$p->af];}); t(function(){$o=new A;br($o->i);return $o->i;}); t(function(){$o=new A;br($o->is);return $o->is;});
t(function(){$o=new A;$r=&$o->fs;$r=5;return $o->fs;}); t(function(){$o=new A;$r=&$o->fb;$r="5";return $o->fb;}); t(function(){$o=new A;$r=&$o->af;$r="5";return $o->af;});
t(function(){$o=new A;$r=&$o->is;$r=5.5;return $o->is;}); t(function(){$o=new A;$r=&$o->i;$r="5";return $o->i;}); t(function(){$o=new A;$o->is="5.5";br3($o->is);return $o->is;});
t(function(){$o=new A;$r=&$o->fs;$r=true;return $o->fs;}); t(function(){$o=new A;$r=&$o->af;$r=true;return $o->af;}); t(function(){$o=new A;$r=&$o->fs;$r=null;return $o->fs;});
