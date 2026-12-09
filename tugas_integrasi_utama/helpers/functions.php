<?php
function is_select($var, $val)
{
    if ($var == $val) {
        return 'selected="selected"';
    }

    return false;
}

function app_url($path = "")
{
    $scriptName = str_replace("\\", "/", $_SERVER["SCRIPT_NAME"] ?? "");
    $base = rtrim(str_replace("\\", "/", dirname($scriptName)), "/");
    if ($base === ".") {
        $base = "";
    }

    $path = ltrim((string) $path, "/");
    return ($base ? $base : "") . ($path !== "" ? "/" . $path : "");
}
?>