<?php

namespace Core;

class View
{
    public static function render($view, $data = [])
    {
        extract($data);
        
        // Check if view file exists
        $viewFile = __DIR__ . "/../Views/pages/{$view}.php";
        if (file_exists($viewFile)) {
             // Clean output buffer to prevent accidental output
            ob_start();
            require $viewFile;
            $content = ob_get_clean();
            
            // Render the layout
            require __DIR__ . '/../Views/layouts/main.php';
        } else {
             die("View {$view} not found.");
        }
    }
}
