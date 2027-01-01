<?php declare(strict_types = 1);

namespace Tests\Integration\Database;

use App\Model\Database\Entity\Entity;
use Contributte\Tester\Toolkit;
use Doctrine\ORM\EntityManagerInterface;
use Nette\DI\Container;
use Tester\Assert;

/** @var Container $container */
$container = require_once __DIR__ . '/../../bootstrap.container.php';

// Repositories return Entity from fetch(), so every entity of the application has to extend it
Toolkit::test(function () use ($container): void {
	/** @var EntityManagerInterface $em */
	$em = $container->getByType(EntityManagerInterface::class);

	$entities = [];

	foreach ($em->getMetadataFactory()->getAllMetadata() as $metadata) {
		if (!str_starts_with($metadata->getName(), 'App\\') || $metadata->isMappedSuperclass) {
			continue;
		}

		$entities[] = $metadata->getName();
		Assert::true(is_subclass_of($metadata->getName(), Entity::class), $metadata->getName() . ' does not extend ' . Entity::class);
	}

	Assert::notSame([], $entities);
});
