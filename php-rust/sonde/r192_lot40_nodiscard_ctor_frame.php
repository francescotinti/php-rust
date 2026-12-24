<?php
#[NoDiscard(1)] function f(){ return 1; } try { f(); } catch (Error $e) { echo get_class($e),": ",$e->getMessage(),"\n",$e->getTraceAsString(); }
