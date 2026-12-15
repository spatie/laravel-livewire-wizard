<?php

namespace Spatie\LivewireWizard;

use Livewire\Component;
use Livewire\Features\SupportLazyLoading\SupportLazyLoading;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;
use Spatie\LivewireWizard\Support\EventEmitter;
use Spatie\LivewireWizard\Support\LazyLoadingTracker;
use Spatie\LivewireWizard\Support\StepSynth;

class WizardServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        $package
            ->name('laravel-livewire-wizard')
            ->hasViews();
    }

    public function bootingPackage()
    {
        Livewire::propertySynthesizer(StepSynth::class);
        $this->registerLivewireTestMacros();

        if ($this->app->runningUnitTests()) {
            $this->app->instance(LazyLoadingTracker::class, $tracker = new LazyLoadingTracker());

            $tracker->listen();
        }
    }

    public function registerLivewireTestMacros()
    {
        Component::macro('testStep', function (string $stepClass, array $state = [], array $params = []) {
            try {
                return Livewire::test(static::class, array_merge(['initialState' => $state], $params))
                    ->testStep($stepClass, $state);
            } finally {
                SupportLazyLoading::$disableWhileTesting = false;
            }
        });

        Testable::macro('testStep', function (string $step, array $state = []) {
            try {
                $stepName = app('livewire.finder')->normalizeName($step);
                $wizard = $this->instance();
                // Every Livewire test render flushes `withoutLazyLoading()`, so carry it over to the step.
                $withoutLazyLoading = SupportLazyLoading::$disableWhileTesting
                    || app(LazyLoadingTracker::class)->mountedWithoutLazyLoading($this->id());

                foreach ($state as $stateStepName => $stepState) {
                    $wizard->setStepState($stateStepName, $stepState);
                }

                $this->set([
                    'allStepState' => $wizard->allStepState,
                    'currentStepName' => $stepName,
                ]);

                if ($withoutLazyLoading) {
                    Livewire::withoutLazyLoading();
                }

                return Livewire::test($step, $this->instance()->getCurrentStepState($stepName))
                    ->emitEvents()->in($this);
            } finally {
                // Livewire only flushes this flag after successful renders.
                SupportLazyLoading::$disableWhileTesting = false;
            }
        });

        Testable::macro('emitEvents', function () {
            return new EventEmitter($this);
        });

        Testable::macro('getStepState', function (?string $step = null) {
            return $this->instance()->getCurrentStepState($step);
        });
    }
}
