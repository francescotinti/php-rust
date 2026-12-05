<?php declare(strict_types=1);
function t(callable $f){static $n=0;$n++;echo "#$n ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function tl(callable $f){static $n=500;$n++;try{$r=$f();echo "#$n ok ",json_encode($r),"\n";}catch(\Throwable $e){echo "#$n ",get_class($e),": ",$e->getMessage(),"\n#{$n}L ",$e->getLine(),"\n#{$n}F ",basename($e->getFile()),"\n#{$n}T ",count($e->getTrace()),"\n#{$n}s ",str_replace("\n"," | ",preg_replace('~/\S*/~','',$e->getTraceAsString())),"\n";}}

class S{function __toString(){echo "[ts]";return "7";}}
class S2{function __toString(){return "x";}}
class P{public float $f=0.0; public int|float $nf=0; public float|string $fs="a"; public ?float $qf=null; public self|float $sf=1.5; public string $s=""; public ?int $qi=null; public int $i=0; public bool $b=false; public float|bool $fb=false; public array|float $af=1.0; public ?P $o=null; public int|string $is=0; public string|float|null $sfn=null; public iterable $it=[]; public mixed $m; public float|int|null $fin;
 public readonly float $rf; public readonly float|string $rfs; public static float $sf2=0.0; public static float|string $sfs="s"; public static ?float $sqf=null;
 public float $hk=0.0 { set(float $v){ $this->hk=$v*2; } } public float|string $hk2="a" { set { $this->hk2=$value; } }
 public private(set) float|string $av="a"; public float|string $un;
 function __construct(public float|string $pp="p", public ?float $pq=null, protected float|null|string $pr=null){}
 function setr($v){$this->rf=$v;return $this->rf;} function setrfs($v){$this->rfs=$v;return $this->rfs;} function setav($v){$this->av=$v;return $this->av;} function getpr(){return $this->pr;}}
class Q extends P{ public float|string $child="c"; function __set($n,$v){echo "[set $n]";} }
function d($v){return gettype($v).":".json_encode($v);}
$vals=['i5'=>5,'f'=>1.5,'s5'=>"5",'sx'=>"x",'n'=>null,'t'=>true,'a'=>[1],'S'=>new S,'S2'=>new S2,'o'=>new stdClass,'big'=>PHP_INT_MAX,'s1e'=>"1e2",'sp'=>" 5",'e'=>""];
foreach(['f','nf','fs','qf','sf','s','qi','i','b','fb','af','o','is','sfn','it','m','fin','hk','hk2','un','pp','pq','child'] as $pn){ foreach($vals as $vn=>$v){ t(function() use($pn,$v,$vn){$o=new Q; $o->$pn=$v; return "$pn<-$vn ".d($o->$pn);}); } }

