<?php
spl_autoload_register(function ($name) {
    $paths = ["controllers", "dao", "models", "lib"];

    foreach($paths as $path) {
        $file = dirname(__FILE__) . "/{$path}/class.{$name}.php";

        if (file_exists($file)) {
            require_once $file;
            break;
        }
    }
});

?>