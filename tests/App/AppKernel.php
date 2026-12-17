<?php

namespace Evotodi\SeedBundle\Tests\App;

use Composer\InstalledVersions;
use Doctrine\Bundle\DoctrineBundle\DoctrineBundle;
use Doctrine\ORM\Configuration;
use Evotodi\SeedBundle\EvotodiSeedBundle;
use Exception;
use Symfony\Bundle\FrameworkBundle\FrameworkBundle;
use Symfony\Bundle\FrameworkBundle\Kernel\MicroKernelTrait;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\Config\Loader\LoaderInterface;
use Symfony\Component\HttpKernel\Kernel;

class AppKernel extends Kernel
{
	use MicroKernelTrait;

	public function __construct()
	{
		parent::__construct('test', true);
	}

    public function registerBundles(): array
    {
        return array(
            new FrameworkBundle(),
            new DoctrineBundle(),
            new EvotodiSeedBundle(),
        );
    }

	/**
	 * @inheritDoc
	 * @throws Exception
	 */
	protected function configureContainer(ContainerBuilder $container, LoaderInterface $loader): void
    {
		$loader->load(__DIR__.'/config.yaml');

		// DoctrineBundle 2 requires an opt-in to use native lazy objects.
		$doctrineBundleVersion = InstalledVersions::getVersion('doctrine/doctrine-bundle');
		if (PHP_VERSION_ID >= 80400
			&& method_exists(Configuration::class, 'enableNativeLazyObjects')
			&& version_compare($doctrineBundleVersion, '2.16.0', '>=')
			&& version_compare($doctrineBundleVersion, '3.0.0', '<')
		) {
			$container->prependExtensionConfig('doctrine', ['orm' => ['enable_native_lazy_objects' => true]]);
		}
	}
}
