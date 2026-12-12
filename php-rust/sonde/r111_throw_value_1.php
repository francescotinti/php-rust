<?php
class D {} try { throw new D; } catch (Error $e) { echo get_class($e), ":", $e->getMessage(), "\n"; }
