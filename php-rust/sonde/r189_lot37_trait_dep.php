<?php
#[Deprecated] trait T{} #[Deprecated("m","2")] trait V{} #[Deprecated(since:"3")] trait W{} class C{ use T, V; } enum E{ use T; case A; } trait U{ use W; } echo "ok\n"; set_error_handler(function($n,$s){ echo "H $n $s\n"; }); if(true){ class D{ use V; } } class N{ use U; } echo "end\n";
