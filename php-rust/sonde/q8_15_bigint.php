<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
function st($o){return d(get_mangled_object_vars($o));}

class BI{public float|string $fs="a"; public float|null $fn=null; public float $f=0.0; function __construct(public float|bool $fb=false){}}
function b1(float|string $x){return d($x);} function b2($v):float|string{return $v;} function b3(float|string $x=PHP_INT_MIN){return d($x);}
foreach([PHP_INT_MAX,PHP_INT_MIN,9007199254740993,-9007199254740993,9007199254740992,0,-1,1<<62] as $v){
 t(fn()=>b1($v)); t(fn()=>d(b2($v)));
 t(function()use($v){$o=new BI;$o->fs=$v;return d($o->fs);});
}
t(fn()=>b3()); t(fn()=>d((new BI(PHP_INT_MAX))->fb));
t(function(){$o=new BI;$o->fn=PHP_INT_MAX;$o->f=PHP_INT_MAX;return d($o->fn,$o->f);});
t(function(){$o=new BI;$w=new stdClass;$w->o=$o;$w->o->fs=9007199254740993;return d($o->fs, $o->fs===9007199254740992.0, (int)$o->fs);});
t(function(){$o=new BI;$o->fs=0;return d($o->fs, $o->fs===0.0, $o->fs==="0", (string)$o->fs, json_encode($o->fs), serialize($o->fs), var_export($o->fs,true));});
t(function(){$o=new BI;$o->fs=-0;$x=b1(-0);return d($o->fs).$x;});
t(function(){$o=new BI;$o->fs=0x7FFFFFFF;$o->fs=0b11;$p=d($o->fs);$o->fs=1_000;return $p.d($o->fs);});
t(function(){$o=new BI;$o->fs=intdiv(10,2);$a=d($o->fs);$o->fs=10%3;$b=d($o->fs);$o->fs=strlen("abc");$c=d($o->fs);$o->fs=PHP_INT_SIZE<=>4;return $a.$b.$c.d($o->fs);});
t(function(){$o=new BI;$o->fs=(int)"7";$a=d($o->fs);$o->fs=true?5:"x";$b=d($o->fs);$o->fs=count([1,2]);return $a.$b.d($o->fs);});
