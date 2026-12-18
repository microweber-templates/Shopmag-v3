<?php

namespace Templates\Shopmag\Providers;

use MicroweberPackages\LaravelTemplates\Providers\BaseTemplateServiceProvider;

class ShopmagTemplateServiceProvider extends BaseTemplateServiceProvider
{
    protected string $moduleName = 'Shopmag';

    protected string $moduleNameLower = 'shopmag';

    public function boot(): void
    {
    }

    public function register(): void
    {
        $this->registerConfig();
        $this->registerViews();
    }
}
