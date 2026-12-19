<?php
function g(){ yield from 5; } function h(){ yield from new stdClass; } function k(){ yield from "abc"; } function n(){ yield from null; } foreach (['g','h','k','n'] as $f) { try { foreach ($f() as $v); } catch (Error $e) { echo $e->getMessage()," "; } }
