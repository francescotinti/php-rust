<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('/, called in.*/','',$e->getMessage()),"\n";}}
$GLOBALS['E']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['E'][]="[$no:$s]";return true;});
function e(){$r=implode('',$GLOBALS['E']);$GLOBALS['E']=[];return $r;}

function fi(int $a){$a++;return $a;}
function ff(float|string $a){return $a;}
function fs(string $a){$a.="!";return $a;}
function fa(array $a){$a[]=1;return count($a);}
function fn2(?int $a,int|string $b=7){$a=$a??0;$b=9;return [$a,$b];}
function fv(int ...$r){foreach($r as &$v){$v++;}return $r;}
function fr(int &$a,$b=1){$a+=$b;return $a;}
function frv($a,&...$r){foreach($r as $k=>&$v){$v="$k!";}return count($r);}
function frd(&$a=5,&$b=6){$a='A';$b='B';return 1;}
function fo(object $o){$o=new ArrayObject;return 1;}
class K{ function m(int $a,float|int $b=0){$a=100;$b=200;return 1;} static function s(string ...$r){foreach($r as &$v)$v='z';return count($r);} function __call($n,$a){$a[0]='magic';return $n;} function __invoke(int $a){$a=77;return 1;} }
t(function(){$x=5;$r=call_user_func_array('fi',['a'=>&$x]);return [$r,$x];});
t(function(){$x=5;$r=call_user_func_array('ff',['a'=>&$x]);return [var_export($r,true),var_export($x,true)];});
t(function(){$x=5;$y=&$x;$r=ff(a:$x);return [var_export($r,true),var_export($x,true)];});
t(function(){$x=5;$y=&$x;$r=ff($x);return [var_export($r,true),var_export($x,true)];});
t(function(){$x=5;$y=&$x;$r=ff(...['a'=>&$x]);return [var_export($r,true),var_export($x,true)];});
t(function(){$x=5;$f='ff';$r=$f(...['a'=>&$x]);return [var_export($r,true),var_export($x,true)];});
t(function(){$x='s';$r=call_user_func_array('fs',['a'=>&$x]);return [$r,$x];});
t(function(){$x=[1];$r=call_user_func_array('fa',['a'=>&$x]);return [$r,$x];});
t(function(){$x=null;$y=1;$r=call_user_func_array('fn2',['b'=>&$y,'a'=>&$x]);return [$r,$x,$y];});
t(function(){$x=1;$y=2;$r=call_user_func_array('fv',[&$x,'k'=>&$y]);return [$r,$x,$y];});
t(function(){$x=1;$r=call_user_func_array('fr',['a'=>&$x,'b'=>4]);return [$r,$x];});
t(function(){$x=1;$r=call_user_func_array('fr',['b'=>4,'a'=>&$x]);return [$r,$x];});
t(function(){$x=1;$r=fr(b:4,a:$x);return [$r,$x];});
t(function(){$x=['k'=>['j'=>1]];$r=fr(b:4,a:$x['k']['j']);return [$r,$x];});
t(function(){$x=[];$r=frd(b:$x['n']['m']);return [$r,$x,e()];});
t(function(){$o=new stdClass;$r=frd(b:$o->p);return [$r,$o];});
t(function(){$x=1;$y=2;$z=3;$r=frv(0,$x,$y,$z);return [$r,$x,$y,$z];});
t(function(){$x=1;$y=2;$z=3;$r=call_user_func_array('frv',[0,&$x,&$y,'n'=>&$z]);return [$r,$x,$y,$z];});
t(function(){$x=1;$y=2;$r=call_user_func_array('frv',['a'=>0,'n'=>&$x,'m'=>&$y]);return [$r,$x,$y];});
t(function(){$x=1;$y=2;$r=frv(...['a'=>0,'n'=>&$x,'m'=>&$y]);return [$r,$x,$y];});
t(function(){$x=1;$y=2;$a=['a'=>0,'n'=>&$x,'m'=>&$y];$f='frv';$r=$f(...$a);return [$r,$x,$y];});
t(function(){$x=1;$y=2;$r=frv(a:0,n:$x,m:$y);return [$r,$x,$y];});
t(function(){$x=1;$r=call_user_func_array('frv',['a'=>0,'n'=>$x]);return [$r,$x,e()];});
t(function(){$o=new stdClass;$p=$o;$r=call_user_func_array('fo',['o'=>&$o]);return [$r,get_class($o)];});
t(function(){$x=5;$y=6;$r=call_user_func_array([new K,'m'],['b'=>&$y,'a'=>&$x]);return [$r,$x,$y];});
t(function(){$x='a';$y='b';$r=call_user_func_array('K::s',[&$x,'q'=>&$y]);return [$r,$x,$y];});
t(function(){$x='a';$r=call_user_func_array([new K,'zz'],['q'=>&$x]);return [$r,$x];});
t(function(){$x=5;$r=call_user_func_array(new K,['a'=>&$x]);return [$r,$x];});
t(function(){$x=5;$c=function(int $a)use(&$x){$a=9;return $x;};$r=call_user_func_array($c,['a'=>&$x]);return [$r,$x];});
t(function(){$x=5;$c=fi(...);$r=call_user_func_array($c,['a'=>&$x]);return [$r,$x];});
t(function(){$a=['a'=>5];$r1=&$a['a'];$b=$a;$r=call_user_func_array('fi',$a);$b['a']=1;return [$r,$a,$b];});
t(function(){$a=['a'=>5];foreach($a as &$v){}$r=call_user_func_array('fi',$a);return [$r,$a];});
t(function(){$a=['a'=>5];foreach($a as &$v){}$r=call_user_func_array('fr',$a);return [$r,$a];});
t(function(){$a=['a'=>5,'b'=>2];$r=call_user_func_array('fr',$a);return [$r,$a,e()];});
t(function(){$in=['a'=>[1,2]];$q=&$in['a'][0];$r=call_user_func_array('fa',$in);$q=50;return [$r,$in];});
t(function(){$in=[[1,2]];$q=&$in[0][0];$f=function(array $a){$a[0]=99;return $a;};$r=call_user_func_array($f,['a'=>$in[0]]);return [$r,$in];});
t(function(){global $G;$G=5;$r=fi(a:$G);return [$r,$G];});
t(function(){static $st=5;$r=call_user_func_array('fi',['a'=>&$st]);return [$r,$st];});
t(function(){$x="5";$r=call_user_func_array('fi',['a'=>&$x]);return [$r,$x];});
t(fn()=>e());

