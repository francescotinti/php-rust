<?php
#[\Deprecated] const DC = 42; try { constant("NOPE"); } catch (Error $e) { echo $e->getMessage(), "\n"; }
