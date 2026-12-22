<?php
trait Hello { function hello() { echo "H"; } }
trait World { function world() { echo "W"; } function x() {} }
class M { use Hello, World { hello as world; Hello::hello insteadof World; } }
echo "ok";
