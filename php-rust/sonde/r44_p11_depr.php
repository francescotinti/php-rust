<?php
function t($n,$f){ echo "#$n "; try { $r=$f(); echo is_string($r)?$r:json_encode($r); } catch(Throwable $x){ echo get_class($x),':',$x->getMessage(),'@',$x->getLine(); } echo "\n"; }

#[\Deprecated("old")] function dp($a=1){ return "d$a"; }
#[\Deprecated] function dg(){ try { yield 1; } finally { echo 'F'; } }
class DC { #[\Deprecated("m")] function m($a){ try { return $a; } finally { echo 'f'; } } #[\Deprecated] static function s(){ return 's'; } }
function eh(){ set_error_handler(function($n,$s,$f,$l){ echo "[",$s,"]"; return true; }); }
function th(){ set_error_handler(function($n,$s){ throw new ErrorException($s); }); }
t(1,function(){ eh(); try { return dp(); } finally { restore_error_handler(); } });
t(2,function(){ th(); try { return dp(); } catch(ErrorException $e){ return 'E:'.$e->getMessage(); } finally { restore_error_handler(); } });
t(3,function(){ th(); try { $o=''; foreach([1,2] as $v){ try { $o.=dp($v); } catch(ErrorException $e){ $o.='E'; continue; } finally { $o.='f'; } } return $o; } finally { restore_error_handler(); } });
t(4,function(){ th(); try { $o=''; foreach([1,2] as $v){ foreach(new ArrayIterator([3,4]) as $w){ try { $o.=dp($w); } catch(ErrorException $e){ $o.='E'; continue 2; } finally { $o.='f'; } } } return $o; } finally { restore_error_handler(); } });
t(5,function(){ eh(); try { $o=''; foreach(dg() as $v){ $o.=$v; } return $o; } finally { restore_error_handler(); } });
t(6,function(){ th(); try { $o=''; try { foreach(dg() as $v){ $o.=$v; } } catch(ErrorException $e){ $o.='E'; } return $o; } finally { restore_error_handler(); } });
t(7,function(){ eh(); try { return (new DC)->m($u); } finally { restore_error_handler(); } });
t(8,function(){ th(); try { return (new DC)->m(1); } catch(ErrorException $e){ return 'E:'.$e->getMessage(); } finally { restore_error_handler(); } });
t(9,function(){ eh(); try { return array_map('dp',[1,2]); } finally { restore_error_handler(); } });
t(10,function(){ th(); try { $o=''; foreach([1,2] as $v){ try { $o.=implode(array_map('dp',[1,2])); } catch(ErrorException $e){ $o.='E'; } finally { $o.='f'; } } return $o; } finally { restore_error_handler(); } });
t(11,function(){ eh(); try { return dp(a:$u).DC::s(); } finally { restore_error_handler(); } });
t(12,function(){ eh(); try { return @dp().dp(2); } finally { restore_error_handler(); } });
t(13,function(){ eh(); try { $f=dp(...); return $f(3); } finally { restore_error_handler(); } });
t(14,function(){ eh(); try { return call_user_func_array('dp',['a'=>4]); } finally { restore_error_handler(); } });
t(15,function(){ th(); try { $f=function(){ try { return dp(); } finally { echo 'F'; } }; try { return $f(); } catch(ErrorException $e){ return 'E'; } } finally { restore_error_handler(); } });
t(16,function(){ th(); try { $f=function(){ foreach([1,2] as $v){ try { return dp(); } catch(ErrorException $e){ echo 'C'; continue; } finally { echo 'F'; } } return 'end'; }; return $f(); } finally { restore_error_handler(); } });
t(17,function(){ eh(); try { $r=(new ReflectionFunction('dp'))->getAttributes()[0]->getName(); return $r.(new ReflectionFunction('dp'))->isDeprecated(); } finally { restore_error_handler(); } });
t(18,function(){ eh(); try { $x=[$u, dp(), $w]; return count($x); } finally { restore_error_handler(); } });
t(19,function(){ eh(); try { return "a{$u}b".dp()."c$w"; } finally { restore_error_handler(); } });
t(20,function(){ $n=0; set_error_handler(function() use(&$n){ $n++; if($n==2) throw new ErrorException('second'); return true; }); try { return dp().dp().dp(); } catch(ErrorException $e){ return 'E'.$n; } finally { restore_error_handler(); } });
