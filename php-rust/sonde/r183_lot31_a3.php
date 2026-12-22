<?php
try { assert(1 > 2, "msg"); } catch (AssertionError $e) { echo $e->getMessage(); }
