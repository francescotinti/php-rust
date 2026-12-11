<?php
try { iterator_apply(); } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); }
