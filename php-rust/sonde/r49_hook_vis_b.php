<?php
declare(strict_types=1);
class H3{private float|string $z="z"{set{$this->z=$value;}} function g(){return $this->z;}}
$o=new H3;
try { $o->z=5; echo "ok\n"; } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(),"\n"; }
try { $o->z="s"; echo "ok\n"; } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(),"\n"; }
$n='z';
try { $o->$n="t"; echo "ok\n"; } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(),"\n"; }
var_dump($o->g());
