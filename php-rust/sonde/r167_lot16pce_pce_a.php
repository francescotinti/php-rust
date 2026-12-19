<?php
class A { const B = parent::C; } try { A::B; } catch (Error $e) { echo get_class($e),": ",$e->getMessage(),"\n"; } echo "after\n";
