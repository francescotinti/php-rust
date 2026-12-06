<?php
function t($l,callable $f){echo "#$l ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
set_error_handler(function($n,$s){echo "[E$n:$s]";return true;});

class P { public $tag='p'; public $arr=[1,2];
  function m($w){ $k=new K; return match($w){
    1=>(static fn($c)=>$c ? $this->tag : 'no')(false),
    2=>(static fn($c)=>$c ? $this->tag : 'no')(true),
    3=>(static fn($a,$b)=>"$a$b")(...['b'=>1]),
    4=>(static fn($a,$b=2)=>"$a$b")(...['b'=>1]),
    5=>iterator_to_array((static fn($a,$b)=>yield $a=>$b)(...['b'=>1,'a'=>'k'])),
    6=>iterator_to_array((static fn($a,$b)=>yield $a=>$b)(1)),
    7=>call_user_func_array(static fn($a,$b)=>"$a$b", ['b'=>1]),
    8=>call_user_func_array(static fn(...$r)=>json_encode($r).static::class, ['x'=>1, 'y'=>2]),
    9=>(static fn(int ...$r)=>array_sum($r))(...[1,'2']),
    10=>(static fn()=>$this?->tag)(),
    11=>(static fn()=>[$this])(),
    12=>(static fn()=>$this::class)(),
    13=>(static fn()=>$this->arr[0])(),
    14=>(static fn()=>$this->m(99))(),
    15=>(static fn()=>fn()=>$this)()(),
    16=>(static fn()=>function(){ return $this; })()(),
    17=>(static fn()=>(function(){ return get_class($this); })->call($k))(),
    18=>(static fn()=>(fn()=>get_class($this))->call($k))(),
    19=>(static fn()=>Closure::bind(fn()=>get_class($this),$k,P::class)())(),
    20=>(static fn()=>(fn()=>static::class)->bindTo($k)())(),
    21=>(fn()=>(static fn()=>fn()=>static::class)()->bindTo($k))()?->__invoke(),
    22=>(static fn()=>new class extends P { function q(){ return (static fn()=>static::class===self::class)(); } })()->q(),
    23=>(static fn()=>$w)(), 
    24=>(static fn()=>array_map(fn($x)=>$x.$w.static::class,[1]))(),
    25=>(static fn(P $p)=>$p->tag)($this),
    26=>(static fn()=>static::m2())(),
    27=>(static fn()=>self::m2())(),
    28=>(static fn()=>P::m2())(),
    29=>(static fn()=>parent::m2())(),
    30=>(static fn()=>$k->m2())(),
    31=>(static fn()=>$k::m2())(),
    32=>(static fn()=>[$k,'m2']())(),
    33=>(static fn()=>call_user_func([$k,'m2']))(),
    34=>(static fn()=>call_user_func('P::m2'))(),
    35=>(static fn()=>(new static)->m2())(),
    36=>(static fn()=>P::m3())(),
    37=>(static fn()=>self::m3())(),
    38=>(static fn()=>static::m3(...)())(),
    39=>(static fn()=>is_callable('P::m2'))(),
    40=>(static fn()=>is_callable([static::class,'m2']))(),
    99=>'r99',
  }; }
  function m2(){ return 'm2:'.static::class; }
  static function m3(){ return 'm3:'.static::class; }
}
class K extends P {}
foreach([new P,new K] as $o) for($i=1;$i<=40;$i++){ t(get_class($o).$i, fn()=>$o->m($i)); }
