<?php
trait T {} $n="T"; try { new $n; } catch (Error $e) { echo $e->getMessage(); }
