<?php

namespace App\Providers;

use App\Contracts\Repositories\CltLayerRepositoryInterface;
use App\Contracts\Repositories\CltLayupRepositoryInterface;
use App\Contracts\Repositories\SupplierRepositoryInterface;
use App\Contracts\Services\CltLayerServiceInterface;
use App\Contracts\Services\CltLayupServiceInterface;
use App\Contracts\Services\LayupImportExportServiceInterface;
use App\Contracts\Services\SupplierServiceInterface;
use App\Repositories\EloquentCltLayerRepository;
use App\Repositories\EloquentCltLayupRepository;
use App\Repositories\EloquentSupplierRepository;
use App\Services\CltLayerService;
use App\Services\CltLayupService;
use App\Services\LayupImportExportService;
use App\Services\SupplierService;
use Illuminate\Support\ServiceProvider;

class DomainServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(SupplierRepositoryInterface::class, EloquentSupplierRepository::class);
        $this->app->bind(CltLayupRepositoryInterface::class, EloquentCltLayupRepository::class);
        $this->app->bind(CltLayerRepositoryInterface::class, EloquentCltLayerRepository::class);

        $this->app->bind(SupplierServiceInterface::class, SupplierService::class);
        $this->app->bind(CltLayupServiceInterface::class, CltLayupService::class);
        $this->app->bind(CltLayerServiceInterface::class, CltLayerService::class);
        $this->app->bind(LayupImportExportServiceInterface::class, LayupImportExportService::class);
    }
}
