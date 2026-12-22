<?php
namespace N;
trait Hello { function hello() { echo "H"; } }
trait World { function world() { echo "W"; } }
class M { use Hello, World { hello as world; } }
