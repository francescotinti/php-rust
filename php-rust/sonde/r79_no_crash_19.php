<?php
namespace { class C {} } namespace N { class C extends \C {} echo get_parent_class(new C); }
