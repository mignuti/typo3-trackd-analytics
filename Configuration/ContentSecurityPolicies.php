<?php

declare(strict_types=1);

/*
 * Content Security Policy (TYPO3 12.3+): with the frontend CSP enabled (feature "security.frontend.enforceContentSecurityPolicy"
 * or a site csp.yaml) the browser would block t.js and its requests to trackd.one. Extend (not replace) script-src and
 * connect-src for the frontend; a missing directive inherits from default-src. TYPO3 11 / 12.0–12.2 do not read this
 * file; the class_exists() guard keeps it harmless if it is included there anyway.
 */

use TYPO3\CMS\Core\Security\ContentSecurityPolicy\Directive;
use TYPO3\CMS\Core\Security\ContentSecurityPolicy\Mutation;
use TYPO3\CMS\Core\Security\ContentSecurityPolicy\MutationCollection;
use TYPO3\CMS\Core\Security\ContentSecurityPolicy\MutationMode;
use TYPO3\CMS\Core\Security\ContentSecurityPolicy\Scope;
use TYPO3\CMS\Core\Security\ContentSecurityPolicy\UriValue;
use TYPO3\CMS\Core\Type\Map;

if (!class_exists(Scope::class) || !class_exists(Map::class)) {
    return [];
}

return Map::fromEntries([
    Scope::frontend(),
    new MutationCollection(
        new Mutation(MutationMode::Extend, Directive::ScriptSrc, new UriValue('https://trackd.one')),
        new Mutation(MutationMode::Extend, Directive::ConnectSrc, new UriValue('https://trackd.one')),
    ),
]);
