<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
function st($o){return d(get_mangled_object_vars($o));}

class L{public float|string $fs="a"; public string $s="s"; public int $i=1; public array $log=[];
 function __construct(){$this->log[]="ctor";}}
function ghost($init){return (new ReflectionClass(L::class))->newLazyGhost($init);}
function proxy($fac){return (new ReflectionClass(L::class))->newLazyProxy($fac);}
$GLOBALS['ev']=[];
function ev($s=null){if($s!==null){$GLOBALS['ev'][]=$s;return;}$r=implode(",",$GLOBALS['ev']);$GLOBALS['ev']=[];return $r;}
t(function(){$o=ghost(function($o){ev("init");$o->fs="i";});$o->fs=5;return ev()."|".d($o->fs);});
t(function(){$o=ghost(function($o){ev("init");throw new DomainException("boom");});try{$o->fs=5;}catch(Throwable $e){return get_class($e).":".$e->getMessage()."|".ev();}return "noerr|".ev()."|".d($o->fs);});
t(function(){$o=ghost(function($o){ev("init");throw new DomainException("boom");});try{$o->fs="s";}catch(Throwable $e){return get_class($e).":".$e->getMessage()."|".ev();}return "noerr|".ev()."|".d($o->fs);});
t(function(){$o=proxy(function(){ev("fac");return new L;});$o->fs=5;return ev()."|".d($o->fs);});
t(function(){$o=proxy(function(){ev("fac");throw new DomainException("boom");});try{$o->fs=5;}catch(Throwable $e){return get_class($e).":".$e->getMessage()."|".ev();}return "noerr|".ev();});
t(function(){$real=new L;$real->fs=&$real->s;$o=proxy(function()use($real){return $real;});try{$o->fs=5;}catch(Throwable $e){return get_class($e)."|".d($real->fs,$real->s);}return "noerr|".d($real->fs,$real->s);});
t(function(){$real=new L;$real->fs=&$real->s;$o=proxy(function()use($real){return $real;});$x=$o->i;try{$o->fs=5;}catch(Throwable $e){return get_class($e)."|".d($real->fs,$real->s);}return "noerr|".d($real->fs,$real->s);});
t(function(){$real=new L;$real->fs=&$real->s;$o=proxy(function()use($real){return $real;});try{$o->fs=1.5;}catch(Throwable $e){return get_class($e)."|".d($real->fs,$real->s);}return "noerr|".d($real->fs,$real->s);});
t(function(){$real=new L;$real->fs=&$real->s;$o=proxy(function()use($real){return $real;});$w=new stdClass;$w->o=$o;try{$w->o->fs=5;}catch(Throwable $e){return get_class($e)."|".d($real->fs,$real->s);}return "noerr|".d($real->fs,$real->s);});
t(function(){$real=new L;$real->fs=&$real->s;$o=proxy(function()use($real){return $real;});$n='fs';try{$o->$n=5;}catch(Throwable $e){return get_class($e)."|".d($real->fs,$real->s);}return "noerr|".d($real->fs,$real->s);});
t(function(){$w=new stdClass;$w->o=ghost(function($o){ev("init");throw new DomainException("boom");});try{$w->o->fs=5;}catch(Throwable $e){return get_class($e).":".$e->getMessage()."|".ev();}return "noerr|".ev();});
t(function(){$w=new stdClass;$w->o=ghost(function($o){ev("init");throw new DomainException("boom");});try{$w->o->fs="s";}catch(Throwable $e){return get_class($e).":".$e->getMessage()."|".ev();}return "noerr|".ev();});
t(function(){$w=new stdClass;$w->o=ghost(function($o){ev("init");$o->fs="i";});$w->o->fs=5;return ev()."|".d($w->o->fs);});
t(function(){$w=new stdClass;$w->o=proxy(function(){ev("fac");throw new DomainException("boom");});try{$w->o->fs=5;}catch(Throwable $e){return get_class($e).":".$e->getMessage()."|".ev();}return "noerr|".ev();});
t(function(){$o=ghost(function($o){ev("init");throw new DomainException("boom");});$n='fs';try{$o->$n=5;}catch(Throwable $e){return get_class($e).":".$e->getMessage()."|".ev();}return "noerr|".ev();});
t(function(){$o=ghost(function($o){ev("init");$o->fs=5;});$x=$o->fs;return ev()."|".d($x);});
t(function(){$rc=new ReflectionClass(L::class);$o=$rc->newLazyGhost(function($o){ev("init");});$rc->getProperty('fs')->skipLazyInitialization($o);$o->fs=5;return ev()."|".d($o->fs)."|".($rc->isUninitializedLazyObject($o)?"lazy":"real");});
t(function(){$rc=new ReflectionClass(L::class);$o=$rc->newLazyGhost(function($o){ev("init");});try{$rc->getProperty('fs')->setRawValueWithoutLazyInitialization($o,5);}catch(Throwable $e){return get_class($e).":".$e->getMessage();}return ev()."|".d($o->fs);});
t(function(){$o=ghost(function($o){ev("init");$o->fs=&$o->s;});try{$o->fs=5;}catch(Throwable $e){return get_class($e)."|".ev()."|".d($o->fs,$o->s);}return "noerr|".ev()."|".d($o->fs,$o->s);});
t(function(){$o=ghost(function($o){ev("init");$o->fs=&$o->s;});$w=[$o];try{$w[0]->fs=5;}catch(Throwable $e){return get_class($e)."|".ev()."|".d($o->fs,$o->s);}return "noerr|".ev()."|".d($o->fs,$o->s);});
// initializer that writes an int itself (strict file)
t(function(){$o=ghost(function($o){$o->fs=7;$o->s="z";});return d($o->s,$o->fs);});
t(function(){$o=proxy(function(){$r=new L;$r->fs=7;return $r;});return d($o->fs);});
