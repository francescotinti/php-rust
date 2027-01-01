<?php
const W=new ArrayObject([1]); try{ class A{ const X=[...W]; } var_dump(A::X); }catch(Error $e){ echo $e->getMessage(),"\n"; } class B{ public $p=[...self::Z]; const Z=5; } try{ new B; }catch(Error $e){ echo $e->getMessage(),"\n"; } function f($x=[...E]){ } const E=5; try{ f(); }catch(Error $e){ echo $e->getMessage(),"\n"; }
