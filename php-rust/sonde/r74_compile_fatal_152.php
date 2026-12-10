<?php
class T { use X { foo as final; foo as public; foo as protected bar; } }
echo "Done\n";
