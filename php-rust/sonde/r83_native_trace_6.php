<?php
try { strlen([]); } catch (TypeError $e) { echo $e->getTraceAsString(), "\n"; }
