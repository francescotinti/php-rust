<?php
interface foo {} interface baz extends foo {} class bar implements foo, baz {} class P implements foo {} class Q extends P implements foo {} echo "x";
