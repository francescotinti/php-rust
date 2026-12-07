<?php
class D { function __construct(public $t){} function __destruct(){ echo '~',$this->t; } }
class S extends D { function __toString(){ throw new LogicException('ts'); } }
function t($n,$f){ echo "#$n "; try { $r=$f(); } catch(Throwable $x){ $r=get_class($x); } unset($x); $f=null; echo '|',$r,"\n"; }
t(1,function(){ try { foreach([1,2] as $b){ str_repeat(new S('s'), 2); } } catch(LogicException $x){ echo 'C'; $x=null; echo 'n'; } echo 'a'; return 'E'; });
t(2,function(){ try { foreach([1,2] as $b){ trim(new S('s')); } } catch(LogicException $x){ echo 'C'; unset($x); echo 'n'; } echo 'a'; return 'E'; });
t(3,function(){ try { foreach([1,2] as $b){ json_encode(new class('j') extends D implements JsonSerializable { function jsonSerialize(): mixed { throw new LogicException('js'); } }); } } catch(LogicException $x){ echo 'C'; $x=null; echo 'n'; } echo 'a'; return 'E'; });
t(4,function(){ try { str_repeat(new S('s'), 2); } catch(LogicException $x){ echo 'C'; $x=null; echo 'n'; } echo 'a'; return 'E'; });
t(5,function(){ try { foreach([1,2] as $b){ str_repeat(new S('s'), 2); } } catch(LogicException $x){ echo 'C'; foreach($x->getTrace() as $f){ echo '[',$f['function'],':',count($f['args']??[]),']'; } $x=null; echo 'n'; } echo 'a'; return 'E'; });
echo "#6 "; try { foreach([1,2] as $b){ str_repeat(new S('s'), 2); } } catch(LogicException $x){ echo 'C'; } unset($x); echo "a\n";
echo "#7 end\n";
