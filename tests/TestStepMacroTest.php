<?php

use Livewire\Features\SupportLazyLoading\SupportLazyLoading;
use Livewire\Livewire;
use Spatie\LivewireWizard\Exceptions\StepDoesNotExist;
use Spatie\LivewireWizard\Tests\TestSupport\Components\MyWizardComponent;
use Spatie\LivewireWizard\Tests\TestSupport\Components\Steps\ExplodingStepComponent;
use Spatie\LivewireWizard\Tests\TestSupport\Components\Steps\FirstStepComponent;
use Spatie\LivewireWizard\Tests\TestSupport\Components\Steps\LazyStepComponent;
use Spatie\LivewireWizard\Tests\TestSupport\Components\Steps\MountStepComponent;
use Spatie\LivewireWizard\Tests\TestSupport\Components\Steps\SecondStepComponent;
use Spatie\LivewireWizard\Tests\TestSupport\Components\WizardWithLazyStep;
use Spatie\LivewireWizard\Tests\TestSupport\Components\WizardWithMountComponent;
use Spatie\LivewireWizard\Tests\TestSupport\Components\WizardWithSfcSteps;

it('can test a step without state', function () {
    MyWizardComponent::testStep(stepClass: FirstStepComponent::class)
        ->assertSee('first step');
});

it('can test a step with initial state', function () {
    MyWizardComponent::testStep(SecondStepComponent::class, [
        'first-step' => [
            'order' => 220,
        ],
    ])
        ->assertSee('Order value is: 220');
});

it('cannot test a step with invalid initial state', function () {
    MyWizardComponent::testStep(SecondStepComponent::class, [
        'random-fake-step' => [
            'order' => 220,
        ],
    ]);
})->throws(Exception::class);

it('can test wizard with params', function () {
    WizardWithMountComponent::testStep(MountStepComponent::class, params: [
        'counter' => 999,
    ])
        ->assertSee('Mount step');
});

it('cannot test wizard without required params', function () {
    WizardWithMountComponent::testStep(MountStepComponent::class);
})->throws(Exception::class);

it('can test a step of a compiled wizard', function () {
    Livewire::test('sfc-wizard')
        ->testStep('sfc-second-step')
        ->assertSee('sfc second step');
});

it('can test a step of a compiled wizard with initial state', function () {
    Livewire::test('sfc-wizard')
        ->testStep('sfc-second-step', [
            'sfc-first-step' => ['name' => 'Freek'],
        ])
        ->assertSee('hello Freek');
});

it('can test a compiled step of a class-based wizard', function () {
    WizardWithSfcSteps::testStep('sfc-second-step', [
        'sfc-first-step' => ['name' => 'Rias'],
    ])
        ->assertSee('hello Rias');
});

it('can navigate from the tested step while preserving wizard state', function (
    string $wizardName,
    string $firstStep,
    string $secondStep,
    string $thirdStep,
    array $initialState,
    array $overrideState,
) {
    $wizard = Livewire::test($wizardName, ['initialState' => [$firstStep => $initialState]]);

    $wizard->testStep($secondStep, [$firstStep => $overrideState])
        ->call('nextStep')
        ->emitEvents()->in($wizard);

    $wizard
        ->assertSet('currentStepName', $thirdStep)
        ->assertSet("allStepState.{$firstStep}", $overrideState)
        ->call('previousStep', [])
        ->assertSet('currentStepName', app('livewire.finder')->normalizeName($secondStep))
        ->assertSet("allStepState.{$firstStep}", $overrideState);
})->with([
    'compiled wizard' => ['sfc-wizard', 'sfc-first-step', 'sfc-second-step', 'sfc-third-step', ['name' => 'Freek'], ['name' => 'Rias']],
    'class-based wizard' => [MyWizardComponent::class, 'first-step', SecondStepComponent::class, 'third-step', ['order' => 12], ['order' => 220]],
]);

it('retains mounted state when testing another step', function () {
    $wizard = Livewire::test('sfc-wizard', [
        'initialState' => ['sfc-first-step' => ['name' => 'Freek']],
    ]);

    $wizard->testStep('sfc-second-step')->assertSee('hello Freek');
});

it('renders a lazy step as a placeholder by default', function () {
    WizardWithLazyStep::testStep(LazyStepComponent::class)
        ->assertSee('loading lazy step')
        ->assertDontSee('lazy step, hello');
});

it('respects withoutLazyLoading when testing a lazy step from a wizard testable', function () {
    $wizard = Livewire::test(WizardWithLazyStep::class);

    Livewire::withoutLazyLoading();

    $wizard->testStep(LazyStepComponent::class)
        ->assertSee('lazy step, hello')
        ->set('name', 'Rias')
        ->assertSee('lazy step, hello Rias');
});

it('respects withoutLazyLoading set before testing the wizard', function () {
    Livewire::withoutLazyLoading();

    Livewire::test(WizardWithLazyStep::class)
        ->testStep(LazyStepComponent::class)
        ->assertSee('lazy step, hello')
        ->set('name', 'Rias')
        ->assertSee('lazy step, hello Rias');
});

it('respects withoutLazyLoading through the static testStep helper', function () {
    Livewire::withoutLazyLoading();

    WizardWithLazyStep::testStep(LazyStepComponent::class)
        ->set('name', 'Freek')
        ->assertSee('lazy step, hello Freek');

    Livewire::test(LazyStepComponent::class)->assertSee('loading lazy step');
    WizardWithLazyStep::testStep(LazyStepComponent::class)->assertSee('loading lazy step');
});

it('keeps withoutLazyLoading scoped to the wizard that was mounted with it', function () {
    Livewire::withoutLazyLoading();

    $wizard = Livewire::test(WizardWithLazyStep::class);
    $otherWizard = Livewire::test(WizardWithLazyStep::class);

    $wizard->testStep(LazyStepComponent::class)->assertSee('lazy step, hello');
    $otherWizard->testStep(LazyStepComponent::class)->assertSee('loading lazy step');
    $wizard->testStep(LazyStepComponent::class)->assertSee('lazy step, hello');
});

it('does not leak withoutLazyLoading when step state is invalid', function () {
    $wizard = Livewire::test(WizardWithLazyStep::class);

    Livewire::withoutLazyLoading();

    expect(fn () => $wizard->testStep(LazyStepComponent::class, ['unknown-step' => []]))
        ->toThrow(StepDoesNotExist::class);

    expect(SupportLazyLoading::$disableWhileTesting)->toBeFalse();
    Livewire::test(LazyStepComponent::class)->assertSee('loading lazy step');
});

it('does not leak withoutLazyLoading when the wizard fails to mount', function () {
    Livewire::withoutLazyLoading();

    expect(fn () => WizardWithMountComponent::testStep(MountStepComponent::class))
        ->toThrow(Exception::class);

    expect(SupportLazyLoading::$disableWhileTesting)->toBeFalse();
    Livewire::test(LazyStepComponent::class)->assertSee('loading lazy step');
});

it('keeps normal lazy step rendering unchanged outside unit tests', function () {
    app()->instance('env', 'production');

    expect(Livewire::mount(WizardWithLazyStep::class, ['showStep' => 'lazy-step']))
        ->toContain('loading lazy step')
        ->not->toContain('lazy step, hello');
});

it('does not leak withoutLazyLoading when the tested step fails to mount', function () {
    Livewire::withoutLazyLoading();

    expect(fn () => Livewire::test(WizardWithLazyStep::class)->testStep(ExplodingStepComponent::class))
        ->toThrow('Step failed to mount');

    expect(SupportLazyLoading::$disableWhileTesting)->toBeFalse();
    Livewire::test(LazyStepComponent::class)->assertSee('loading lazy step');
});
