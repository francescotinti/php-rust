<?php
set_error_handler(function($n,$s,$f,$l){ if(!(error_reporting() & $n)) return false; throw new ErrorException($s,0,$n,$f,$l); });
function t($l,$f){ echo "#$l "; try{ echo json_encode($f()); }catch(\Throwable $e){ echo get_class($e),': ',$e->getMessage(),' @',$e->getLine(); } echo "\n"; }
class Container { private array $b=[]; private array $inst=[];
  function bind(string $k, callable $f, bool $shared=false){ $this->b[$k]=[$f,$shared]; return $this; }
  function make(string $k, array $params=[]){ if(isset($this->inst[$k])) return $this->inst[$k]; try { [$f,$sh]=$this->b[$k]; } catch(ErrorException $e){ throw new RuntimeException("unbound $k", 0, $e); }
    $o = $f($this, ...$params); if($sh) $this->inst[$k]=$o; return $o; }
  function call(callable $f, array $named=[]){ return call_user_func_array($f, $named); } }
class Mailer { function __construct(public string $dsn, public int $retries=3, public ?float $timeout=null){} function send(string $to, string $body='', bool ...$flags){ return [$to,strlen($body),$flags]; } }
class Pipeline { private $pipes=[]; function through(...$p){ $this->pipes=$p; return $this; }
  function then(Closure $dest){ $p=array_reduce(array_reverse($this->pipes), fn($next,$pipe)=>fn($x)=>is_callable($pipe)?$pipe($x,$next):(new $pipe)->handle($x,$next), $dest); return $p; } }
class Trim { function handle($x, $next){ return $next(trim($x)); } }
class Upper { function handle($x, Closure $next){ try { return $next(strtoupper($x)); } finally { echo '[up]'; } } }
$c=new Container;
$c->bind('mailer', fn($c, ...$p)=>new Mailer(...$p), true)->bind('cfg', fn()=>['a'=>1]);
t(1, fn()=>$c->make('mailer', ['dsn'=>'smtp://x','timeout'=>2])->timeout);
t(2, fn()=>$c->make('nope'));
t(3, fn()=>$c->make('nope2')?->x);
t(4, fn()=>$c->call([$c->make('mailer'),'send'], ['body'=>'hey','to'=>'a@b']));
t(5, fn()=>$c->call([$c->make('mailer'),'send'], ['body'=>'hey']));
t(6, fn()=>$c->call([new Mailer('d'),'send'], ['a@b','x',true,'flags'=>1]));
t(7, fn()=>$c->call(fn(int $a, int $b=2)=>$a+$b, ['b'=>'5','a'=>'1']));
t(8, fn()=>$c->call('strtoupper', ['string'=>'abc']));
t(9, fn()=>(new Pipeline)->through(Trim::class, Upper::class, fn($x,$n)=>$n($x.'!'))->then(fn($x)=>$x)('  hi '));
t(10, fn()=>(new Pipeline)->through(Upper::class, fn($x,$n)=>$n($x.$undef))->then(fn($x)=>$x)('hi'));
t(11, fn()=>(new Pipeline)->through(fn($x,$n)=>$n($x[5]), Upper::class)->then(fn($x)=>$x)('hi'));
t(12, fn()=>$c->make('cfg')['zz']);
t(13, function() use($c){ try { return $c->make('cfg')['zz']; } catch(ErrorException $e){ return 'dflt:'.$e->getMessage(); } });
t(14, function() use($c){ $r=[]; foreach(['a','b'] as $k){ try { $r[]=$c->make('cfg')[$k]; } catch(ErrorException $e){ $r[]='?'; } } return $r; });
t(15, function(){ $f=function(){ try { yield 1; yield $nope; } catch(ErrorException $e){ yield 'in-gen'; } }; return iterator_to_array($f(), false); });
t(16, function(){ $f=function(){ foreach([1,2] as $v){ try { yield $v => $arr[$v]; } catch(ErrorException $e){ yield 'c'.$v; } } }; return iterator_to_array($f(), false); });
t(17, function(){ $acc=[]; $g=(function() use(&$acc){ try { $x = yield $undef; $acc[]=$x; } finally { $acc[]='fin'; } })(); try { $g->current(); $g->send(5); } catch(ErrorException $e){ $acc[]='out:'.$e->getMessage(); } return $acc; });
t(18, function(){ $m = new Mailer('d', '4'); return @$m->nope ?? $m->retries; });
t(19, function(){ return @file_get_contents('/nonexistent/zz') === false ? 'no' : 'yes'; });
t(20, function(){ $a=[]; return @$a['x']['y'] ?? 'd'; });
t(21, function(){ $o=new Mailer('d'); try { return @$o->send(); } catch(ArgumentCountError $e){ return 'ACE'; } });
t(22, function(){ $o=new stdClass; return [$o->zz ?? 1, isset($o->q), @$o->q]; });
t(23, function(){ static $n=0; try { return intdiv(1, $n); } catch(DivisionByZeroError $e){ return $undefined ?? 'z'; } });
t(24, function(){ try { return (new Mailer('d'))->send(to: 'x', body: $nobody); } catch(ErrorException $e){ return 'EE:'.$e->getMessage(); } });
t(25, function(){ try { return array_map(fn(int $x)=>$x*2, [1,'2',3.0]); } catch(ErrorException $e){ return 'EE'; } });
t(26, function(){ try { return array_map(fn(int $x)=>$x*2, [1.5]); } catch(ErrorException $e){ return 'EE:'.$e->getMessage(); } });
t(27, function(){ $r=[]; foreach([1.5, 2, '3 x'] as $v){ try { $r[]=(fn(int $x)=>$x)($v); } catch(Throwable $e){ $r[]=get_class($e); } } return $r; });
t(28, function(){ $r = (function(): int { try { return $q; } catch(ErrorException $e){ return -1; } })(); return $r; });
t(29, function(){ return (function(): ?int { try { return $q; } finally { } })(); });
t(30, function(){ return (function(){ try { return $q; } catch(ErrorException $e){ return 'in'; } finally { echo '[f]'; } })(); });
