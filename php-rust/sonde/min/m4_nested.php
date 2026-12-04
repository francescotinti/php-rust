<?php declare(strict_types=1);
class N { public self|float|null $af=null; public ?N $o=null; }
$o=new N; $o->o=new N;
try { $o->o->af=6; var_dump($o->o->af); } catch(Throwable $e){ echo get_class($e),": ",$e->getMessage(),"\n"; }
