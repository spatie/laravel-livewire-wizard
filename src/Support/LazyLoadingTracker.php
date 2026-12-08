<?php

namespace Spatie\LivewireWizard\Support;

use Livewire\Features\SupportLazyLoading\SupportLazyLoading;
use Spatie\LivewireWizard\Components\WizardComponent;

use function Livewire\on;

/**
 * Remembers which wizards were mounted under `Livewire::withoutLazyLoading()`,
 * since Livewire flushes that flag after every test render.
 */
class LazyLoadingTracker
{
    /** @var array<string, true> */
    protected array $wizardIds = [];

    public function listen(): void
    {
        on('mount', function ($component) {
            if ($component instanceof WizardComponent && SupportLazyLoading::$disableWhileTesting) {
                $this->wizardIds[$component->getId()] = true;
            }
        });
    }

    public function mountedWithoutLazyLoading(string $wizardId): bool
    {
        return isset($this->wizardIds[$wizardId]);
    }
}
