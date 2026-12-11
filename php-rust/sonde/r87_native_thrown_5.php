<?php
try { str_repeat("x", -1); } catch (Error $e) { var_dump($e->getTrace()[0]); }
