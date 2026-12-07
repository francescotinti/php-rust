<?php
function t($n,$f){ echo "#$n "; try { echo $f(); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(); } echo "\n"; }
t(1,function(){ $o=''; try { foreach([1,2] as $v){ $o.='('; try { continue; } finally { throw new LogicException('x'); } } } catch(LogicException $e){ $o.='C'; } finally { $o.='F'; } return $o; });
t(2,function(){ $o=''; try { foreach([1,2] as $v){ $o.='('; try { continue; } finally { throw new LogicException('x'); } } } catch(LogicException $e){ $o.='C'; } try { $o.='t'; } finally { $o.='F'; } return $o; });
t(3,function(){ $o=''; try { foreach([1,2] as $v){ $o.='('; try { continue; } finally { if($v==1) throw new LogicException('x'); } } } catch(LogicException $e){ $o.='C'; } finally { $o.='F'; } return $o; });
