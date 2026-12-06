<?php
function x($v){return is_float($v)?'f('.var_export($v,true).')':(is_object($v)?get_class($v):(is_array($v)?'['.implode(',',array_map(fn($k,$e)=>(is_int($k)?'':$k.'=>').x($e),array_keys($v),$v)).']':var_export($v,true)));}
function tr($e){return implode(' < ',array_map(fn($f)=>(isset($f['class'])?$f['class'].$f['type']:'').$f['function'].'@'.($f['line']??'-').'('.(isset($f['args'])?implode(',',array_map('x',$f['args'])):'').')',array_slice($e->getTrace(),0,-2)));}
function t($f){static $n=0;$n++;echo "#$n ";try{$r=x($f());}catch(Throwable $e){$r=get_class($e).': '.$e->getMessage().' L'.$e->getLine().' '.basename($e->getFile()).' T['.tr($e).']';}echo $r,"\n";}

class T{public int $i=5; public float $f=1.5; public string $s='9'; public ?array $na=null; public int|float $n=2;}
function fi(int &$a){$r=$a;return $r;}
function fni(?int &$a=null){$r=$a;$a=42;return $r;}
function fa(array &$a){$a[]=1;return count($a);}
function fna(?array &$a=null){$a[]=1;return count($a);}
function ff(float &$a){return $a;}
function fs(string &$a){return $a;}
function fb(bool &$a){return $a;}
function fif(int|float &$a){return $a;}
function fis(int|string &$a){return $a;}
function fd(int &$a=7,int &$b=8){return [$a,$b];}
function fo(?object &$o){$o??=new stdClass;return 1;}
function two(int &$a,string &$b){$t=$a;$a=(int)$b;$b=(string)$t;return 1;}
t(function(){$r=fi($u);return [$r,$u];});
t(function(){$r=fni($u);return [$r,$u];});
t(function(){$r=fni();return $r;});
t(function(){$r=fa($u);return [$r,$u];});
t(function(){$r=fna($u);return [$r,$u];});
t(function(){$a=[];$r=fna($a['x']['y']);return [$r,$a];});
t(function(){$o=new T;$r=fna($o->na);return [$r,$o->na];});
t(function(){$o=new T;$r=fa($o->na);return [$r,$o->na];});
t(function(){$v='5';$r=fi($v);return [$r,$v];});
t(function(){$v='5.0';$r=fi($v);return [$r,$v];});
t(function(){$v=5;$r=ff($v);return [$r,$v];});
t(function(){$v=5;$r=fs($v);return [$r,$v];});
t(function(){$v='';$r=fb($v);return [$r,$v];});
t(function(){$v='5';$r=fif($v);return [$r,$v];});
t(function(){$v=5.5;$r=fif($v);return [$r,$v];});
t(function(){$v=true;$r=fif($v);return [$r,$v];});
t(function(){$v=5.5;$r=fis($v);return [$r,$v];});
t(function(){$v=5.0;$r=fis($v);return [$r,$v];});
t(function(){$r=fd();return $r;});
t(function(){$v='3';$r=fd($v);return [$r,$v];});
t(function(){$v='3';$r=fd(b:$v);return [$r,$v];});
t(function(){$r=fo($u);return [$r,$u];});
t(function(){$a=5;$b='6';two($a,$b);return [$a,$b];});
t(function(){$a='5';$b=6;two($a,$b);return [$a,$b];});
t(function(){$a='5';$b=6;two(b:$b,a:$a);return [$a,$b];});
t(function(){$a='5';$b=6;call_user_func_array('two',[&$a,&$b]);return [$a,$b];});
t(function(){$a='5';$b=6;call_user_func_array('two',['b'=>&$b,'a'=>&$a]);return [$a,$b];});
t(function(){$o=new T;$r=fi($o->i);return [$r,$o->i];});
t(function(){$o=new T;$r=ff($o->f);return [$r,$o->f];});
t(function(){$o=new T;$r=fif($o->n);return [$r,$o->n];});
t(function(){$o=new T;$r=fs($o->s);return [$r,$o->s];});
t(function(){$o=new T;$w=&$o->s;$v='5';$r=fi($v);return [$r,$v];});
t(function(){$o=new T;$w=&$o->s;$v=5;$r=ff($v);return [$r,$v];});
t(function(){$a=['3','4'];array_walk($a,function(int &$v,$k){$v*=2;});return $a;});
t(function(){$a=['3','4'];array_walk($a,function(int &$v,$k,$m){$v*=$m;},3);return $a;});
t(function(){$a=['a'=>['3'],'b'=>'4'];array_walk_recursive($a,function(int &$v){$v++;});return $a;});
t(function(){$a=['3','1','2'];usort($a,function(int &$p,int &$q){return $p<=>$q;});return $a;});
t(function(){preg_match('/(a)(b)?/','ac',$m);return fa($m);});
t(function(){$s='abc';$r=preg_replace_callback('/b/',function(array $m){return strtoupper($m[0]);},$s,-1,$cnt);return [$r,fi($cnt),$cnt];});
