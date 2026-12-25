<?php

namespace Templates\Mega\Providers;

use MicroweberPackages\LaravelTemplates\Providers\BaseTemplateServiceProvider;

class MegaTemplateServiceProvider extends BaseTemplateServiceProvider
{
    protected string $moduleName = 'Mega';

    protected string $moduleNameLower = 'mega';

    public function boot(): void
    {
    }

    public function register(): void
    {
        $this->registerConfig();
        $this->registerViews();
    }
}
