<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}

class S{function __toString(){return "str";}}
class T0{public int $p; public static int $s; public array $arr=[]; function __construct(){} }
class C0{function __construct(public int $p){}}
class R0{function __construct(public readonly int $p){}}
class T1{public float $p; public static float $s; public array $arr=[]; function __construct(){} }
class C1{function __construct(public float $p){}}
class R1{function __construct(public readonly float $p){}}
class T2{public string $p; public static string $s; public array $arr=[]; function __construct(){} }
class C2{function __construct(public string $p){}}
class R2{function __construct(public readonly string $p){}}
class T3{public bool $p; public static bool $s; public array $arr=[]; function __construct(){} }
class C3{function __construct(public bool $p){}}
class R3{function __construct(public readonly bool $p){}}
class T4{public ?int $p; public static ?int $s; public array $arr=[]; function __construct(){} }
class C4{function __construct(public ?int $p){}}
class R4{function __construct(public readonly ?int $p){}}
class T5{public ?float $p; public static ?float $s; public array $arr=[]; function __construct(){} }
class C5{function __construct(public ?float $p){}}
class R5{function __construct(public readonly ?float $p){}}
class T6{public int|float $p; public static int|float $s; public array $arr=[]; function __construct(){} }
class C6{function __construct(public int|float $p){}}
class R6{function __construct(public readonly int|float $p){}}
class T7{public float|string $p; public static float|string $s; public array $arr=[]; function __construct(){} }
class C7{function __construct(public float|string $p){}}
class R7{function __construct(public readonly float|string $p){}}
class T8{public int|string $p; public static int|string $s; public array $arr=[]; function __construct(){} }
class C8{function __construct(public int|string $p){}}
class R8{function __construct(public readonly int|string $p){}}
class T9{public ?string $p; public static ?string $s; public array $arr=[]; function __construct(){} }
class C9{function __construct(public ?string $p){}}
class R9{function __construct(public readonly ?string $p){}}
class T10{public array $p; public static array $s; public array $arr=[]; function __construct(){} }
class C10{function __construct(public array $p){}}
class R10{function __construct(public readonly array $p){}}
class T11{public iterable $p; public static iterable $s; public array $arr=[]; function __construct(){} }
class C11{function __construct(public iterable $p){}}
class R11{function __construct(public readonly iterable $p){}}
class T12{public object $p; public static object $s; public array $arr=[]; function __construct(){} }
class C12{function __construct(public object $p){}}
class R12{function __construct(public readonly object $p){}}
class T13{public self|float $p; public static self|float $s; public array $arr=[]; function __construct(){} }
class C13{function __construct(public self|float $p){}}
class R13{function __construct(public readonly self|float $p){}}
class T14{public float|bool $p; public static float|bool $s; public array $arr=[]; function __construct(){} }
class C14{function __construct(public float|bool $p){}}
class R14{function __construct(public readonly float|bool $p){}}
class T15{public int|float|null $p; public static int|float|null $s; public array $arr=[]; function __construct(){} }
class C15{function __construct(public int|float|null $p){}}
class R15{function __construct(public readonly int|float|null $p){}}
class T16{public mixed $p; public static mixed $s; public array $arr=[]; function __construct(){} }
class C16{function __construct(public mixed $p){}}
class R16{function __construct(public readonly mixed $p){}}
class T17{public Stringable|string $p; public static Stringable|string $s; public array $arr=[]; function __construct(){} }
class C17{function __construct(public Stringable|string $p){}}
class R17{function __construct(public readonly Stringable|string $p){}}
class T18{public int|bool $p; public static int|bool $s; public array $arr=[]; function __construct(){} }
class C18{function __construct(public int|bool $p){}}
class R18{function __construct(public readonly int|bool $p){}}
class T19{public float|array $p; public static float|array $s; public array $arr=[]; function __construct(){} }
class C19{function __construct(public float|array $p){}}
class R19{function __construct(public readonly float|array $p){}}
class T20{public string|bool $p; public static string|bool $s; public array $arr=[]; function __construct(){} }
class C20{function __construct(public string|bool $p){}}
class R20{function __construct(public readonly string|bool $p){}}
class T21{public float|false $p; public static float|false $s; public array $arr=[]; function __construct(){} }
class C21{function __construct(public float|false $p){}}
class R21{function __construct(public readonly float|false $p){}}
class T22{public int|float|string $p; public static int|float|string $s; public array $arr=[]; function __construct(){} }
class C22{function __construct(public int|float|string $p){}}
class R22{function __construct(public readonly int|float|string $p){}}
class T23{public ?self $p; public static ?self $s; public array $arr=[]; function __construct(){} }
class C23{function __construct(public ?self $p){}}
class R23{function __construct(public readonly ?self $p){}}
class T24{public float|null|string $p; public static float|null|string $s; public array $arr=[]; function __construct(){} }
class C24{function __construct(public float|null|string $p){}}
class R24{function __construct(public readonly float|null|string $p){}}

$vals=[5,5.0,5.5,'5','5.5','abc','1e2',' 5','5 ',true,false,null,[],[1],new S,new stdClass,PHP_INT_MAX,9.3e18,NAN,-0.0,'',"0",-1,'0x1A','1e400'];
$forms=[
 'set'=>function($c,$v){$o=new $c;$o->p=$v;return $o->p;},
 'ctor'=>function($c,$v){$k='C'.substr($c,1);$o=new $k($v);return $o->p;},
 'ro'=>function($c,$v){$k='R'.substr($c,1);$o=new $k($v);return $o->p;},
 'named'=>function($c,$v){$k='C'.substr($c,1);$o=new $k(p:$v);return $o->p;},
 'spread'=>function($c,$v){$k='C'.substr($c,1);$o=new $k(...['p'=>$v]);return $o->p;},
 'static'=>function($c,$v){$c::$s=$v;return $c::$s;},
 'dyn'=>function($c,$v){$o=new $c;$n='p';$o->$n=$v;return $o->$n;},
 'ref'=>function($c,$v){$o=new $c;try{$o->p=$v;}catch(Throwable $e){return 'init:'.get_class($e);}$r=&$o->p;$r=5;$r=$v;return $o->p;},
 'plus'=>function($c,$v){$o=new $c;try{$o->p=$v;}catch(Throwable $e){return 'init:'.get_class($e);}$o->p+=1;return $o->p;},
 'inc'=>function($c,$v){$o=new $c;try{$o->p=$v;}catch(Throwable $e){return 'init:'.get_class($e);}$o->p++;return $o->p;},
 'cat'=>function($c,$v){$o=new $c;try{$o->p=$v;}catch(Throwable $e){return 'init:'.get_class($e);}$o->p.='1';return $o->p;},
 'coal'=>function($c,$v){$o=new $c;try{$o->p=null;}catch(Throwable $e){return 'init:'.get_class($e);}$o->p??=$v;return $o->p;},
 'clonew'=>function($c,$v){$o=new $c;$o2=clone $o;$o2->p=$v;return [$o2->p,isset($o->p)];},
 'refl'=>function($c,$v){$o=new $c;(new ReflectionProperty($c,'p'))->setValue($o,$v);return $o->p;},
 'unser'=>function($c,$v){if(is_object($v))return 'skip';$o=unserialize('O:'.strlen($c).':"'.$c.'":1:{s:1:"p";'.serialize($v).'}');return $o->p;},
];
$n=0;
foreach($forms as $fn=>$f){ foreach(range(0,24) as $i){ foreach($vals as $vi=>$v){ $n++; 
  try{$r=d($f('T'.$i,$v));}catch(Throwable $e){$r=get_class($e).':'.$e->getMessage();}
  echo "#$n $fn T$i v$vi ",str_replace("\n"," ",$r),"\n"; }}}

