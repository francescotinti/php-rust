<?php
function t($n,$f){ echo "#$n "; try { $r=$f(); echo is_string($r)?$r:json_encode($r); } catch(Throwable $x){ echo get_class($x),':',$x->getMessage(),'@',$x->getLine(); } echo "\n"; }

class Conn { public $log=''; public $open=false; function open(){ $this->open=true; $this->log.='o'; } function close(){ $this->open=false; $this->log.='c'; }
  function query($q){ if($q==='bad') throw new RuntimeException('sql'); $this->log.='q'; return [$q]; } }
class Pool { public $free=[]; public $busy=0; function __construct(){ $this->free=[new Conn,new Conn]; }
  function using(callable $f){ $c=array_pop($this->free); if(!$c) throw new LogicException('exhausted'); $this->busy++; try { $c->open(); try { return $f($c); } finally { $c->close(); } } finally { $this->busy--; $this->free[]=$c; } } }
class Repo { function __construct(public Pool $p){}
  function findAll(array $qs){ return $this->p->using(function(Conn $c) use($qs){ $out=[]; foreach($qs as $q){ try { $out=array_merge($out,$c->query($q)); } catch(RuntimeException $e){ $out[]='ERR'; continue; } finally { $out[]='.'; } } return $out; }); }
  function first(array $qs){ return $this->p->using(function(Conn $c) use($qs){ foreach($qs as $q){ try { $r=$c->query($q); if($r) return $r[0]; } finally { $c->log.='f'; } } return null; }); }
  function stream(array $qs){ $c=array_pop($this->p->free); $c->open(); try { foreach($qs as $q){ foreach($c->query($q) as $row){ yield $row; } } } finally { $c->close(); $this->p->free[]=$c; } } }
t(1,function(){ $r=new Repo(new Pool); return [$r->findAll(['a','bad','b']),$r->p->busy,count($r->p->free),$r->p->free[1]->log]; });
t(2,function(){ $r=new Repo(new Pool); return [$r->first(['a','b']),$r->p->busy,$r->p->free[1]->log]; });
t(3,function(){ $r=new Repo(new Pool); try { $r->first(['bad']); } catch(RuntimeException $e){ return [$e->getMessage(),$r->p->busy,count($r->p->free),$r->p->free[1]->log]; } });
t(4,function(){ $r=new Repo(new Pool); $o=[]; foreach($r->stream(['a','b','c']) as $row){ $o[]=$row; } return [$o,count($r->p->free)]; });
t(5,function(){ $r=new Repo(new Pool); $o=[]; try { foreach($r->stream(['a','bad','c']) as $row){ $o[]=$row; } } catch(RuntimeException $e){ $o[]='E'; } return [$o,count($r->p->free)]; });
t(6,function(){ $p=new Pool; $r=$p->using(fn($a)=>$p->using(fn($b)=>$p->busy)); try { $p->using(fn($a)=>$p->using(fn($b)=>$p->using(fn($c)=>1))); } catch(LogicException $e){ $r.=$e->getMessage(); } return [$r,$p->busy,count($p->free)]; });
t(7,function(){ $p=new Pool; $res=[]; foreach(['a','bad','b'] as $q){ try { $res[]=$p->using(fn($c)=>$c->query($q)[0]); } catch(RuntimeException $e){ $res[]='x'; } } return [$res,$p->busy,count($p->free)]; });
function parse(array $toks){ $i=0; $depth=0; $out=''; try { while($i<count($toks)){ $tk=$toks[$i++]; try { switch($tk){ case '(': $depth++; continue 2; case ')': if(--$depth<0) throw new ParseError('unbalanced'); break; case ';': if($depth==0) break 2; break; default: $out.=$tk; } } finally { $out.=$depth; } } return $out; } finally { if($depth>0) $out.='!'; } }
t(8,fn()=>parse(['a','(','b',')','c']));
t(9,fn()=>parse(['a',';','b']));
t(10,function(){ try { return parse(['a',')']); } catch(ParseError $e){ return 'PE:'.$e->getMessage(); } });
t(11,fn()=>parse(['(','(',';','x',')',')',';','y']));
class Evt { public $stopped=false; } 
class Disp { public $l=[]; public $log=''; function on($n,$f,$prio=0){ $this->l[$n][$prio][]=$f; } function fire($n,Evt $e){ if(empty($this->l[$n])) return $e; krsort($this->l[$n]); foreach($this->l[$n] as $prio=>$fs){ foreach($fs as $f){ try { $f($e,$this); if($e->stopped) break 2; } catch(DomainException $x){ $this->log.='!'; continue 2; } finally { $this->log.=$prio; } } } return $e; } }
t(12,function(){ $d=new Disp; $d->on('e',fn($e)=>null,5); $d->on('e',function($e){ $e->stopped=true; },5); $d->on('e',fn($e)=>null,5); $d->on('e',fn($e)=>null,1); $d->fire('e',new Evt); return $d->log; });
t(13,function(){ $d=new Disp; $d->on('e',function(){ throw new DomainException; },9); $d->on('e',fn($e)=>null,9); $d->on('e',fn($e)=>null,1); $d->on('e',fn($e)=>null,1); $d->fire('e',new Evt); return $d->log; });
t(14,function(){ $d=new Disp; $d->on('a',function($e,$d){ $d->fire('b',new Evt); },1); $d->on('b',function($e){ throw new DomainException; },2); $d->on('b',function($e){ $e->stopped=true; },1); $d->on('a',fn($e)=>null,0); $d->fire('a',new Evt); return $d->log; });
t(15,function(){ $d=new Disp; $d->on('a',function(){ throw new LogicException('L'); },3); $d->on('a',fn()=>null,1); try { $d->fire('a',new Evt); } catch(LogicException $e){ $d->log.='L'; } $d->fire('a2',new Evt); return $d->log; });
function tpl(array $nodes,array $ctx){ $buf=''; $lvl=ob_get_level(); ob_start(); try { foreach($nodes as $n){ if(is_array($n)){ [$kind,$arg,$body]=$n; if($kind==='for'){ foreach($ctx[$arg]??[] as $item){ try { $r=tpl($body,['it'=>$item]+$ctx); if($r==='__break') break; echo $r; } catch(OutOfRangeException $e){ continue; } } } elseif($kind==='if'){ if(!empty($ctx[$arg])) echo tpl($body,$ctx); } } elseif($n==='{{it}}'){ if($ctx['it']===0) throw new OutOfRangeException; if($ctx['it']===9) return '__break'; echo $ctx['it']; } else echo $n; } return ob_get_contents(); } finally { ob_end_clean(); if(ob_get_level()!==$lvl) echo 'LEVEL'; } }
t(16,fn()=>tpl(['<', ['for','xs',['[','{{it}}',']']], '>'],['xs'=>[1,2,3]]));
t(17,fn()=>tpl(['<', ['for','xs',['[','{{it}}',']']], '>'],['xs'=>[1,0,3]]));
t(18,fn()=>tpl(['<', ['for','xs',['[','{{it}}',']']], ['if','k',['K']], '>'],['xs'=>[1,9,3],'k'=>1]));
t(19,fn()=>tpl([['for','xs',[['for','ys',['{{it}}']],'|']]],['xs'=>[1,2],'ys'=>[4,0,5]]));
function fsm(array $in){ $st='idle'; $log=''; foreach($in as $ev){ try { switch($st){ case 'idle': if($ev==='go'){ $st='run'; continue 2; } break; case 'run': if($ev==='err') throw new RuntimeException('e'); if($ev==='stop'){ $st='idle'; break; } if($ev==='halt') break 2; break; } $log.='-'; } catch(RuntimeException $e){ $st='idle'; $log.='E'; } finally { $log.=$st[0]; } } return $log; }
t(20,fn()=>fsm(['x','go','y','err','go','stop','go','halt','z']));
t(21,function(){ $it=new ArrayIterator([3,1,2]); $o=[]; foreach($it as $k=>$v){ try { if($v===1){ $it->offsetSet(5,7); continue; } $o[]=$v; } finally { $o[]='f'; } } return $o; });
t(22,function(){ $o=[]; $tree=new RecursiveIteratorIterator(new RecursiveArrayIterator([1,[2,[3,4]],5])); foreach($tree as $v){ try { if($v==3) continue; if($v==5) break; $o[]=$v; } finally { $o[]='d'.$tree->getDepth(); } } return $o; });
t(23,function(){ $s=new SplObjectStorage; $a=new stdClass; $b=new stdClass; $s[$a]='a'; $s[$b]='b'; $o=''; foreach($s as $obj){ try { foreach($s as $obj2){ if($obj===$obj2) continue 2; $o.=$s[$obj].$s[$obj2]; } } finally { $o.='|'; } } return $o; });
t(24,function(){ $q=new SplQueue; foreach([1,2,3] as $x) $q->enqueue($x); $o=''; while(!$q->isEmpty()){ $j=$q->dequeue(); try { if($j==2){ $q->enqueue(4); continue; } $o.=$j; } finally { $o.='.'; } } return $o; });
t(25,function(){ $log=''; $a=function() use(&$log){ static $n=0; try { if(++$n<3) throw new RuntimeException("n$n"); return "ok$n"; } finally { $log.="f$n"; } }; $backoff=function(callable $f,int $max) use(&$log){ for($i=0;;$i++){ try { return $f(); } catch(RuntimeException $e){ if($i+1>=$max) throw $e; $log.='w'; } } }; return [$backoff($a,5),$log]; });
