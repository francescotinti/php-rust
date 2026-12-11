<?php
class C implements Countable { function count(): int { return 1 % 0; } } try { count(new C); } catch (Error $e) { echo $e->getTraceAsString(), "\n"; }
