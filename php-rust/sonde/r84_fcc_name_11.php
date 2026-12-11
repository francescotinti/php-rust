<?php
try { $c = later(...); echo "made"; } catch (Error $e) { echo $e->getMessage(); } if (true) { function later() {} }
