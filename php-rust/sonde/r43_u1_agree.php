<?php
function t($n,$f){ echo "#$n "; try { echo $f(); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(); } echo "\n"; }
t(1,function(){ $o=''; foreach([1,2] as $a){ goto out; } out: foreach([7,8,9] as $v){ try { foreach(['x','y'] as $b){ try { break; } finally { if($v==8) throw new LogicException('f'); } } $o.=$v; } catch(LogicException $e){ $o.='C'; } } return $o; });
t(2,function(){ $o=''; foreach([1,2] as $a){ goto out; } out: foreach([7,8,9] as $v){ try { foreach(['x','y'] as $b){ foreach(['p','q'] as $c){ try { break 2; } finally { if($v==8) throw new LogicException('f'); } } } $o.=$v; } catch(LogicException $e){ $o.='C'; } } return $o; });
t(3,function(){ $o=''; foreach([7,8,9] as $v){ try { foreach(['x','y'] as $b){ try { break; } finally { if($v==8) throw new LogicException('f'); } } $o.=$v; } catch(LogicException $e){ $o.='C'; } } return $o; });
t(4,function(){ $o=''; foreach([7,8,9] as $v){ try { foreach(['x','y'] as $b){ foreach(['p','q'] as $c){ try { break 2; } finally { if($v==8) throw new LogicException('f'); } } } $o.=$v; } catch(LogicException $e){ $o.='C'; } } return $o; });
