<?php

namespace Spatie\LivewireWizard\Tests\TestSupport\Components\Steps;

use Livewire\Attributes\Lazy;
use RuntimeException;
use Spatie\LivewireWizard\Components\StepComponent;

#[Lazy]
class ExplodingStepComponent extends StepComponent
{
    public function mount(): void
    {
        throw new RuntimeException('Step failed to mount');
    }

    public function render()
    {
        return '<div></div>';
    }
}
