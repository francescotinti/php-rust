<?php
class N { function __toString() { echo "ts "; return "nope"; } } $k = new N; echo $$k ?? "d", "\n";
