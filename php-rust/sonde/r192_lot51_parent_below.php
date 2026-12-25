<?php
echo "start\n"; try { new B; } catch (Error $e) { echo $e->getMessage(), "\n"; } class B extends A {} class A {} new B; echo "ok\n";
