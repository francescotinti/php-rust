<?php declare(strict_types=1);
class P { private string $x="p"; function setP($v){ $this->x=$v; } function getP(){ return $this->x; } }
class K extends P { private float|string $x="k"; }
$o=new K;
try { $o->setP(5); echo "no error\n"; } catch(Throwable $e){ echo get_class($e),": ",$e->getMessage(),"\n"; }
var_dump($o->getP());
