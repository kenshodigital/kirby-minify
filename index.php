<?php

declare(strict_types=1);

use Kirby\Cms\App;

use function Kensho\Minify\html;
use function Kensho\Minify\xml;

App::plugin(name: 'kensho/minify', extends: [
	'hooks' => [
		'page.render:after' => function (string $contentType, string $html): string {
			if ($contentType === 'html') {
				return html(source: $html);
			}
			if ($contentType === 'xml') {
				return xml(source: $html);
			}
			return $html;
		},
	],
]);
