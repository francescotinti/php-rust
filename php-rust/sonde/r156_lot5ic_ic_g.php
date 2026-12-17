<?php
echo 1; $x = 1; try { $x::f(); } catch (Error $e) { echo $e->getMessage(); } try { new ($x); } catch (Error $e) { echo $e->getMessage(); }
