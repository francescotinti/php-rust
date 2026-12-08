<?php
class D { function __construct(public $t){} function __destruct(){ echo '!',$this->t; } }
class DP extends D { function __construct($t){ parent::__construct($t); } }
class DW extends D { public $w; function __construct($t){ parent::__construct($t); $this->w=WeakReference::create($this); } }
class DX extends D { public $w; function __construct($t){ parent::__construct($t); $this->w=new stdClass; } }
class DG extends D { function __destruct(){ echo '!',$this->t,'g',gc_collect_cycles(); } }
function t($n,$f){ echo "#$n "; $f(); echo "|\n"; }
t(1,function(){ (function(...$p){ $l=new DP('l'); })(new DP('a')); });
t(2,function(){ (function(...$p){ $l=new DW('l'); })(new DW('a')); });
t(3,function(){ (function(...$p){ $l=new DX('l'); })(new DX('a')); });
t(4,function(){ (function(...$p){ $l=new DG('l'); })(new D('a')); });
t(5,function(){ (function(...$p){ $l=new D('l'); })(new DW('a')); });
t(6,function(){ (function(...$p){ $l=new DW('l'); })(new D('a')); });
t(7,function(){ (function($p){ $l=new DW('l'); })(new DW('a')); });
t(8,function(){ $a=new DW('a'); $l=new DW('l'); });
t(9,function(){ $a=new D('a'); $l=new DG('l'); });
