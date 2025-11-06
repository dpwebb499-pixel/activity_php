<?php
// define a few different variables
$theme = "GeneratePress";
$customizations = 3;
$isSimple = true;

// user-defined function that uses two variables
function summarizeCustomization($theme, $customizations) {
    return "I’m using the $theme theme and working on about $customizations clean customizations.";
}

// display results in an H2
echo "<h2>" . summarizeCustomization($theme, $customizations) . "</h2>";

// compare JavaScript and PHP
echo "<p>JavaScript runs right in the browser, making things feel instant and
 interactive, while PHP runs the server side of things, handling the code before the 
 page even loads. Both have their place, but I like how PHP builds the structure that JavaScript brings to life.
 as this is something id like to investigate more,how codes work and what they do exactly</p>";
?>
