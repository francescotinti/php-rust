<?php
declare(strict_types=1);
class A{}
class Hk{ public float|string $b="b"{set{$this->b=$value;}} public float|string $c="c"; public float|string $h="h"{set(float|string $value){$this->h=$value;}} function w($v){ $this->c=$v; } }
$o=new Hk;
try { $o->b=5; var_dump($o->b); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(),"\n"; }
try { $o->c=5; var_dump($o->c); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(),"\n"; }
try { $o->w(6); var_dump($o->c); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(),"\n"; }
try { $o->h=5; var_dump($o->h); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(),"\n"; }
