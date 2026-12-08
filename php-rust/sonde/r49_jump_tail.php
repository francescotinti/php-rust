<?php
class A { public $a = 1; function __construct(public $n='A'){} function __destruct() { echo "~{$this->n}"; } }
class T { public $a = 1; function __destruct() { throw new Exception('d'); } }
function t($n,$f){ echo "#$n "; try { $r=$f(); echo '=',json_encode($r); } catch(Throwable $e){ echo '|',get_class($e),':',$e->getMessage(); } echo "|\n"; }
t(1,function(){ foreach ([0] as $_) { try { foreach (new A as $v) { try { break 2; } finally { echo "f1"; } } } finally { echo "f2"; } } echo 'end'; });
t(2,function(){ foreach ([0] as $_) { try { foreach (new A as $v) { try { return 5; } finally { echo "f1"; } } } finally { echo "f2"; } } echo 'end'; });
t(3,function(){ foreach (new A('o') as $_) { try { foreach (new A('i') as $v) { try { continue 2; } finally { echo "f1"; } } } finally { echo "f2"; } } echo 'end'; });
t(4,function(){ foreach ([0] as $_) { try { foreach (new T as $v) { try { return 5; } finally { echo "f1"; } } } catch (Exception $e) { echo 'c2'; } finally { echo "f2"; } } echo 'end'; return 6; });
t(5,function(){ foreach ([0] as $_) { foreach (new T as $v) { try { break 2; } catch (Exception $e) { echo 'c1'; } finally { echo "f1"; } } } echo 'end'; });
t(6,function(){ foreach (new A as $v) { try { goto out; } finally { echo "f1"; } } out: echo 'end'; });
t(7,function(){ try { foreach (new T as $v) { try { goto out; } catch (Exception $e) { echo 'c1'; } finally { echo "f1"; } } out: echo 'end'; } catch (Exception $e) { echo 'c0'; } });
t(8,function(){ foreach ([1,2] as $i) { foreach (new A("a$i") as $v) { try { continue 2; } finally { echo "f$i"; } } } echo 'end'; });
