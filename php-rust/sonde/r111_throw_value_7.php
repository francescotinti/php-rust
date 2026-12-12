<?php
class D {} try { try { throw new Exception("a"); } finally { throw new D; } } catch (Error $e) { echo get_class($e), ":", $e->getMessage(), "<-", get_class($e->getPrevious()), "\n"; }
