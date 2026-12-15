<?php

namespace Spatie\LivewireWizard\Tests\TestSupport\Components\Steps;

use Livewire\Attributes\Lazy;
use Spatie\LivewireWizard\Components\StepComponent;

#[Lazy]
class LazyStepComponent extends StepComponent
{
    public string $name = '';

    public function render()
    {
        return <<<'BLADE'
            <div>
                lazy step, hello {{ $name }}
            </div>
        BLADE;
    }

    public function placeholder()
    {
        return <<<'BLADE'
            <div>
                loading lazy step
            </div>
        BLADE;
    }
}
