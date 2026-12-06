<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
function tr($f){try{$r=$f();return $r instanceof Traversable?d(iterator_to_array($r,false)):d($r);}catch(Throwable $e){return get_class($e).":".$e->getMessage()."@".$e->getLine()."/".basename($e->getFile())."#".count($e->getTrace())."[".implode(",",array_map(fn($f)=>($f['class']??'').($f['type']??'').$f['function'].'('.count($f['args']??[]).')',$e->getTrace()))."]";}}

class P{ const K=7; public function m($a,$b=self::K,...$rest){return [static::class,$a,$b,$rest];}
 public static function s($x,$y=[1,2],$z=null){return [static::class,$x,$y,$z];}
 public function __construct(protected $a=1,public readonly int $b=2,private ?string $c=null){} function dump(){return [$this->a,$this->b,$this->c];}}
class Q extends P{ public function m($x,$renamed=9,...$more){return ['Q',$x,$renamed,$more,parent::m(b:$renamed,a:$x)];}
 public static function s($x,$y=[3],$z=null,$w=4){return ['Qs',parent::s(z:$z,x:$x),$w];}}
trait Tr{ function tm($p,$q=5){return [$p,$q,self::class];} static function ts(int ...$n){return $n;} abstract function ab($k);}
class U{use Tr; function ab($k,$j=1){return [$k,$j];}}
enum En:int{case A=1;case B=2; const D=self::A; function lab(string $pre,string $suf=''){return $pre.$this->name.$suf;} static function mk(int $v,bool $try=false){return $try?self::tryFrom($v):self::from($v);}}
function nf(P $o,string ...$names){return array_keys($names);}
$cl=function($a,$b=2) {return [$a,$b,isset($this)?get_class($this):'none'];};
t(function(){return tr(fn()=>(new P)->m(b:1,a:2));});
t(function(){return tr(fn()=>(new Q)->m(renamed:1,x:2));});
t(function(){return tr(fn()=>(new Q)->m(b:1,a:2));});
t(function(){return tr(fn()=>(new Q)->m(1,2,3,k:4));});
t(function(){return tr(fn()=>(new Q)->m(x:1,k:4,j:5));});
t(function(){return tr(fn()=>Q::s(w:1,x:2));});
t(function(){return tr(fn()=>Q::s(z:1,x:2,y:3));});
t(function(){return tr(fn()=>P::s(...['z'=>1,'x'=>2]));});
t(function(){return tr(fn()=>call_user_func_array('Q::s',['w'=>1,'x'=>2]));});
t(function(){return tr(fn()=>call_user_func_array([new Q,'parent::m'],['a'=>1]));});
t(function(){return tr(fn()=>(new P(c:'x',a:5))->dump());});
t(function(){return tr(fn()=>(new P(b:'7'))->dump());});
t(function(){return tr(fn()=>(new P(b:'x'))->dump());});
t(function(){return tr(fn()=>(new P(...['c'=>'x','b'=>3]))->dump());});
t(function(){return tr(fn()=>(new Q(c:'x',d:5))->dump());});
t(function(){return tr(fn()=>(new U)->tm(q:1,p:2));});
t(function(){return tr(fn()=>(new U)->tm(q:1));});
t(function(){return tr(fn()=>U::ts(1,2,a:3));});
t(function(){return tr(fn()=>U::ts(...['a'=>'3','b'=>4]));});
t(function(){return tr(fn()=>U::ts(...['a'=>'x']));});
t(function(){return tr(fn()=>(new U)->ab(j:2,k:1));});
t(function(){return tr(fn()=>(new U)->ab(j:2));});
t(function(){return tr(fn()=>En::A->lab(suf:'!',pre:'<'));});
t(function(){return tr(fn()=>En::A->lab(suf:'!'));});
t(function(){return tr(fn()=>En::D->lab(...['suf'=>'!','pre'=>'<']));});
t(function(){return tr(fn()=>En::mk(try:true,v:9));});
t(function(){return tr(fn()=>En::mk(try:true));});
t(function(){return tr(fn()=>En::from(value:2));});
t(function(){return tr(fn()=>En::tryFrom(value:5));});
t(function(){return tr(fn()=>En::from(...['value'=>1]));});
t(function(){return tr(fn()=>En::from(...['value'=>1],...[2]));});
t(function(){return tr(fn()=>En::from(...['v'=>1]));});
t(function(){return tr(fn()=>call_user_func_array([En::class,'from'],['value'=>2]));});
t(function(){return tr(fn()=>call_user_func_array('En::tryFrom',['value'=>2,'x'=>1]));});
t(function(){return tr(fn()=>nf(new P,a:'1',b:'2'));});
t(function(){return tr(fn()=>nf(names:'1',o:new P));});
t(function(){return tr(fn()=>nf(o:new P,o2:'x'));});
t(function(){global $cl;return tr(fn()=>$cl(...['b'=>1,'a'=>2]));});
t(function(){global $cl;return tr(fn()=>Closure::bind($cl,new P,P::class)(...['b'=>1,'a'=>2]));});
t(function(){global $cl;return tr(fn()=>$cl->bindTo(new Q)(...['b'=>1]));});
t(function(){global $cl;return tr(fn()=>$cl->call(new Q,...['b'=>1,'a'=>3]));});
t(function(){global $cl;return tr(fn()=>call_user_func_array($cl->bindTo(new U),['b'=>1,'a'=>3]));});
t(function(){$o=null;return tr(fn()=>$o?->m(b:1,a:2));});
t(function(){$o=new Q;return tr(fn()=>$o?->m(x:1,renamed:2));});
t(function(){return tr(fn()=>(new P)->m(...['a'=>1],...['b'=>2],...[3]));});
t(function(){return tr(fn()=>(new P)->m(...[1,2,3],...['k'=>2]));});
