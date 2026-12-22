<?php
trait Hello { function hello() { echo "H"; } }
trait World { abstract function world(); }
class M { use Hello, World { hello as world; } }
(new M)->world();
