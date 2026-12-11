<?php
try { $e = exit(...); $e(new stdClass); } catch (TypeError $t) { echo $t->getMessage(); }
