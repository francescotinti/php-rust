<?php
try { $f = "assert"; $f(false); } catch (AssertionError $e) { var_dump($e->getMessage()); }
