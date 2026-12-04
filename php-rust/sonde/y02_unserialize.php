<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();var_dump(...$v);return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
class A{ public int $i=1; public float|string $fs="5"; public string $s="s"; public mixed $m=1; public int|float $if=1; public ?A $a=null; public A|float|null $af=null; public float|bool $fb=false; public $u=1;
 static float|string $sfs="5"; static string $ss="s"; static int $si=1; static A|float|null $saf=null; static mixed $sm=1; }
function fs(float|string $x){return $x;} function af(A|float|null $x){return $x;} function rfs(float|string &$x){} function fb(float|bool $x){return $x;}
class U{ public float|string $fs="5"; public string $s="s"; function __unserialize(array $a){ $this->fs=$a["fs"]; } function __serialize():array{return ["fs"=>5];} static function __set_state($a){$u=new U; $u->fs=$a["fs"]; return $u;} }
t(function(){ $u=unserialize(serialize(new U)); return d($u->fs); });
t(function(){ $u=U::__set_state(["fs"=>5,"s"=>"s"]); return d($u->fs); });
t(function(){ $o=new A; $o->s=&$o->fs; $q=unserialize(serialize($o)); unset($o); try{$q->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($q->s,$q->fs);} return d($q->s,$q->fs); });
t(function(){ $o=new A; $o->s=&$o->fs; $q=unserialize(serialize($o)); unset($o); try{$q->fs++;}catch(\Throwable $e){return get_class($e)." ".d($q->s,$q->fs);} return d($q->s,$q->fs); });
t(function(){ $q=unserialize('O:1:"A":2:{s:2:"fs";s:1:"5";s:1:"s";R:2;}'); try{$q->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($q->s,$q->fs);} return d($q->s,$q->fs); });
t(function(){ $q=unserialize('O:1:"A":1:{s:2:"fs";i:5;}'); return d($q->fs); });
t(function(){ $q=unserialize('O:1:"A":1:{s:2:"af";i:5;}'); return d($q->af); });
t(function(){ $q=unserialize('O:1:"A":1:{s:1:"i";d:5;}'); return d($q->i); });
t(function(){ $q=unserialize('O:1:"A":1:{s:1:"s";i:5;}'); return d($q->s); });
t(function(){ $q=unserialize('O:1:"A":1:{s:2:"fb";i:5;}'); return d($q->fb); });
t(function(){ $o=new A; $o->fs=5; $q=unserialize(serialize($o)); return d($q->fs, serialize($o)); });
t(function(){ $o=new A; $o->af=5; return var_export($o,true); });
t(function(){ $o=new A; $o->fs=5; $a=(array)$o; return d($a["fs"]); });
t(function(){ $o=new A; $o->fs=5; return json_encode($o); });
t(function(){ $o=new A; $o->fs=7; $q=unserialize(serialize($o)); $q->fs=8; return d($q->fs,$o->fs); });
t(function(){ $o=new A; $o->s=&$o->fs; $x=serialize($o); unset($o); $q=unserialize($x); $q->if=1; try{$q->af=5;}catch(\Throwable $e){return get_class($e);} return d($q->af); });
