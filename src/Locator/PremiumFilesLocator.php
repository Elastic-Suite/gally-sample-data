<?php

/**
 * DISCLAIMER.
 *
 * Do not edit or add to this file if you wish to upgrade Gally to newer versions in the future.
 *
 * @author    Gally Team <elasticsuite@smile.fr>
 * @copyright 2022-present Smile
 * @license   Open Software License v. 3.0 (OSL-3.0)
 */

declare(strict_types=1);

namespace Gally\SampleData\Locator;

use Gally\Bundle\State\ExtraBundleProvider;
use Gally\SampleData\GallySampleDataBundle;
use Hautelook\AliceBundle\FixtureLocatorInterface;
use Nelmio\Alice\IsAServiceTrait;

final class PremiumFilesLocator implements FixtureLocatorInterface
{
    use IsAServiceTrait;

    public function __construct(
        private FixtureLocatorInterface $decoratedFixtureLocator,
        private ExtraBundleProvider $extraBundleProvider,
    ) {
    }

    public function locateFiles(array $bundles, string $environment): array
    {
        $files = $this->decoratedFixtureLocator->locateFiles($bundles, $environment);
        // If premium bundles are not installed, we do not run premium fixtures
        if (empty($this->getExtraBundlesCleaned())) {
            $files = array_filter($files, [$this, 'filterPremiumFixtures']);
        }

        return $this->putLegacyPremiumFirst(array_values($files));
    }

    /**
     * Alice creates the objects of the last file it reads first, so a file read first gets the
     * highest ids. The back office lists boosts and thesauri by id: reading the legacy catalogs'
     * premium files first puts their boosts and thesauri at the bottom of those lists. Only these
     * files move, so every other entity keeps its id.
     *
     * @param string[] $files
     *
     * @return string[]
     */
    private function putLegacyPremiumFirst(array $files): array
    {
        $legacy = array_filter($files, static fn (string $file): bool => str_contains($file, '/DataFixtures/default/premium/'));

        return array_values(array_merge($legacy, array_diff($files, $legacy)));
    }

    protected function getExtraBundlesCleaned(): array
    {
        $sampleDataBundleName = explode('\\', GallySampleDataBundle::class);
        $sampleDataBundleName = array_pop($sampleDataBundleName);

        $extraBundles = $this->extraBundleProvider->get();
        $sampleDataBundleKey = array_search($sampleDataBundleName, array_column($extraBundles, 'name'), true);
        if (false !== $sampleDataBundleKey) {
            unset($extraBundles[$sampleDataBundleKey]);
        }

        return $extraBundles;
    }

    private function filterPremiumFixtures(string $file): bool
    {
        return !str_contains($file, '/premium/');
    }
}
