<?php
try { echo constant("Nope::A"); } catch (Error $e) { echo $e->getMessage(); }
