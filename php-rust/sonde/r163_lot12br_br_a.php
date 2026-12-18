<?php
class P { function bar(&$a){} static function sb(&$a){} } class M extends P {} call_user_func_array([new M,"bar"],[1]); call_user_func([new M,"bar"],1); call_user_func("M::sb",1); call_user_func_array(["M","sb"],[1]); trait T { function tb(&$x){} } class U { use T; } call_user_func([new U,"tb"],1); function g(&$z){} call_user_func("g",1);
