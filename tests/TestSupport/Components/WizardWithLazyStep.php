<?php

namespace Spatie\LivewireWizard\Tests\TestSupport\Components;

use Spatie\LivewireWizard\Components\WizardComponent;
use Spatie\LivewireWizard\Tests\TestSupport\Components\Steps\ExplodingStepComponent;
use Spatie\LivewireWizard\Tests\TestSupport\Components\Steps\FirstStepComponent;
use Spatie\LivewireWizard\Tests\TestSupport\Components\Steps\LazyStepComponent;

class WizardWithLazyStep extends WizardComponent
{
    public function steps(): array
    {
        return [
            FirstStepComponent::class,
            LazyStepComponent::class,
            ExplodingStepComponent::class,
        ];
    }
}
