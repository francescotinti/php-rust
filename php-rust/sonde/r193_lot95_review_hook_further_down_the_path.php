<?php
class P{ public $p='a'; public $n=1; public $arr=[]; }
class H{ public $v; public P $h { get { echo "[get]"; return $this->v; } } function __construct(){ $this->v=new P; } 
 function inside(){ $l=[$this]; $l[0]->h->p='in'; $this->h->p.='!'; return $this->v->p; } }
$h=new H; $w=[$h]; $o=new stdClass; $o->h=$h; $ao=new ArrayObject([$h]);
foreach([fn()=>$w[0]->h->p='w', fn()=>$o->h->h->p='o', fn()=>$w[0]->h->n++, fn()=>$w[0]->h->p.='x', fn()=>$o->h->h->n+=2, fn()=>$w[0]->h->arr[]=1, fn()=>$o->h->h->arr['k']=1, fn()=>$ao[0]->h->p='ao', fn()=>$h->inside(), fn()=>$w[0]->h->p ??= 'c', fn()=>isset($w[0]->h->p), fn()=>$o->h->h->p ?? 'd'] as $i=>$f){ try{ echo $i,': '; var_dump($f()); }catch(Throwable $e){ echo get_class($e),': ',$e->getMessage(),"\n"; } }
echo json_encode($h->v),"\n";
