<?php declare(strict_types = 1);

namespace Tests\Integration\Router;

use App\Router\RouterFactory;
use Contributte\Tester\Toolkit;
use Nette\Http\Request;
use Nette\Http\UrlScript;
use Tester\Assert;

require_once __DIR__ . '/../../bootstrap.php';

$match = static function (string $path): array {
	$params = RouterFactory::createRouter()->match(new Request(new UrlScript('http://localhost' . $path, '/')));

	return [$params['presenter'] ?? null, $params['locale'] ?? null, $params['action'] ?? null];
};

Toolkit::test(function () use ($match): void {
	Assert::same(['Basic', 'en_GB', 'default'], $match('/'));
	Assert::same(['Advanced', 'en_GB', 'default'], $match('/advanced'));
	Assert::same(['Advanced', 'cs_CZ', 'default'], $match('/advanced/cs_CZ'));
	Assert::same(['Advanced', 'cs_CZ', 'deleteArticle'], $match('/advanced/cs_CZ/delete-article'));
});

// Action without locale
Toolkit::test(function () use ($match): void {
	Assert::same(['Basic', 'en_GB', 'deleteBook'], $match('/basic/delete-book'));
});

// Generated link leads to the same action
Toolkit::test(function () use ($match): void {
	$url = RouterFactory::createRouter()->constructUrl(
		['presenter' => 'Basic', 'action' => 'readBook', 'id' => 1],
		new UrlScript('http://localhost/', '/')
	);

	Assert::same('http://localhost/basic/read-book?id=1', $url);
	Assert::same(['Basic', 'en_GB', 'readBook'], $match('/basic/read-book'));
});
