<?php
try { assert(false); } catch (AssertionError $e) { echo $e->getLine(), $e->getTraceAsString(); }
