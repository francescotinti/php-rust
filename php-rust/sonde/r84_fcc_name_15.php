<?php
namespace N; $c = late(...); echo "made"; function late() { return 5; } echo $c();
