<?php // weak file; inc/zs.php is strict
require __DIR__."/../inc/zs.php";
class W { public string $s="w"; }
$w=new W; $x=new S; $x->thr=true;
try { $w->s=$x; echo "no error\n"; } catch(Throwable $e){ echo get_class($e),": ",$e->getMessage(),"\n"; }
var_dump($w->s);
