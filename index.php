<?php

require __DIR__ . '/vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

$loader = new FilesystemLoader(__DIR__ . '/templates');

// Autoescape defaults to the 'html' strategy — this is the setting most
// people rely on and assume is "safe everywhere". It is NOT safe for every
// HTML context; it's only reliably safe for HTML text nodes.
$twig = new Environment($loader, [
    'autoescape' => 'html',
]);

// An attacker-controlled value. Notice it contains no & < > " ' characters,
// so htmlspecialchars() (what the 'html' strategy uses) leaves it untouched.
$payload = 'x onmouseover=alert(document.cookie)//';

echo "Payload: $payload\n\n";

echo "=== vulnerable.twig (default {{ name }}, unquoted attribute) ===\n";
echo $twig->render('vulnerable.twig', ['name' => $payload]);

echo "\n=== safe.twig ({{ name|e('html_attr') }}, quoted attribute) ===\n";
echo $twig->render('safe.twig', ['name' => $payload]);
echo "\n";
