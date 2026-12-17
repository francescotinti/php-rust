<?php
echo 1; try { ("a")::f(); } catch (Error $e) { echo $e->getMessage(); }
