<?php
class D { function __destruct() { echo "dtor\n"; } } try { throw new D; } catch (Error $e) { echo "caught\n"; } echo "end\n";
