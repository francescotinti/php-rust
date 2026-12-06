<?php
function t($l,callable $f){echo "$l: ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}

class S { public $a; public $b; function __construct(){ $x=[1]; $this->a=&$x; $this->b=&$x; } function __sleep(){ return ['a','b']; } }
class S2 { public $a; public $b; function __serialize():array{ $v=5; return ['a'=>&$v,'b'=>&$v,'o'=>$this->o,'o2'=>$this->o]; } public $o; function __construct(){ $this->o=new stdClass; } function __unserialize(array $d):void{ $this->a=$d; } }
class S3 { public float|string $f=1.5; public $r; function __sleep(){ return ['f','r']; } }
t('sleep refs', fn()=>serialize(new S));
t('serialize refs', fn()=>serialize(new S2));
t('roundtrip', function(){ $o=unserialize(serialize(new S)); $o->a[]=2; return $o->b; });
t('nested', fn()=>serialize([new S,new S]));
t('same obj twice', function(){ $s=new S; return serialize([$s,$s]); });
t('S3', function(){ $o=new S3; $o->r=&$o->f; return serialize($o); });
t('array refs', function(){ $a=[1]; $a[1]=&$a[0]; return serialize($a); });
t('obj prop ref arr', function(){ $o=new stdClass; $o->x=1; $o->y=&$o->x; return serialize($o); });
t('var_export closure', fn()=>var_export(strlen(...),true));
t('fcc strlen', fn()=>(strlen(...))(...['string'=>'abc']));
t('fcc strlen bad', fn()=>(strlen(...))(...['str'=>'abc']));
t('fcc user', function(){ $g=function($a,$b=2){ return [$a,$b]; }; return ($g(...))(...['b'=>1,'a'=>0]); });
t('fcc same closure', function(){ $g=function(){}; return $g(...)===$g; });
t('fcc str', function(){ $s='str_repeat'; return ($s(...))(...['string'=>'a','times'=>2]); });
t('fcc str method', function(){ $s='ArrayObject::class'; return is_callable($s); });
t('fcc invokable', function(){ $o=new class { function __invoke($a,$b=3){ return [$a,$b]; } }; return ($o(...))(...['b'=>1,'a'=>2]); });
t('fcc invokable name', function(){ $o=new class { function __invoke($a=1){ return 1; } }; $f=$o(...); is_callable($f,false,$n); return preg_replace('/@.*/','@',$n); });
t('fcc arr', function(){ $o=new ArrayObject([3,1]); $c=[$o,'count']; return ($c(...))(); });
t('fcc arr static str', function(){ $c='DateTime::createFromFormat'; return ($c(...))('Y','2020')->format('Y'); });
t('fcc builtin method', fn()=>((new ArrayObject([1,2]))->count(...))());
t('fcc builtin method named', fn()=>((new ArrayObject([1,2]))->offsetGet(...))(...['key'=>1]));
t('fcc bad', function(){ $c='nope_fn'; return $c(...); });
t('fcc bad arr', function(){ $c=['Nope','x']; return $c(...); });
t('fcc int', function(){ $c=5; return $c(...); });
t('fcc null', function(){ $c=null; return $c(...); });
t('fcc undef method', fn()=>(new stdClass)->x(...));
t('fcc undef static', fn()=>stdClass::x(...));
t('fcc undef class', fn()=>Nope::x(...));
t('fcc on null', function(){ $n=null; return $n->x(...); });
t('fc bool', fn()=>Closure::fromCallable(true));
t('fc arr1', fn()=>Closure::fromCallable(['strlen']));
t('fc closure', function(){ $g=fn()=>1; return Closure::fromCallable($g)===$g; });
t('fc parent', function(){ $o=new class extends ArrayObject { function g(){ return Closure::fromCallable('parent::count'); } }; return ($o->g())(); });
t('fc self', function(){ $o=new class { static function a(){ return 1; } function g(){ return Closure::fromCallable('self::a'); } }; return ($o->g())(); });
t('fc static str', function(){ $o=new class { static function a(){ return 1; } function g(){ return Closure::fromCallable('static::a'); } }; return ($o->g())(); });
t('fc arr parent', function(){ $o=new class extends ArrayObject { function g(){ return Closure::fromCallable([$this,'parent::count']); } }; return ($o->g())(); });
