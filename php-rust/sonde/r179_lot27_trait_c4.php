<?php
trait Hello { function hello() { echo "H"; } }
trait World { function world() { echo "W"; } }
class M { use Hello, World { hello as world; }
 function world() { echo "own"; } }
(new M)->world();
