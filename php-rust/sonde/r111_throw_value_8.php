<?php
class D {} function f() { throw new D; } try { f(); } catch (Error $e) { echo $e->getLine(), "|", $e->getTraceAsString(), "\n"; }
