<?php

namespace Tests\Unit\Services;

use App\Contracts\Repositories\SupplierRepositoryInterface;
use App\Models\Supplier;
use App\Services\SupplierService;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Pagination\LengthAwarePaginator;
use Mockery;
use Mockery\MockInterface;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Tests\TestCase;

class SupplierServiceTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();

        parent::tearDown();
    }

    public function test_paginate_delegates_to_repository_with_trimmed_search(): void
    {
        $paginator = new LengthAwarePaginator([], 0, 5);
        $repository = Mockery::mock(SupplierRepositoryInterface::class, function (MockInterface $mock) use ($paginator): void {
            $mock->shouldReceive('paginateWithSearch')
                ->once()
                ->with('Nordic')
                ->andReturn($paginator);
        });

        $service = new SupplierService($repository);

        $this->assertSame($paginator, $service->paginate('  Nordic  '));
    }

    public function test_export_csv_returns_streamed_response(): void
    {
        $supplier = new Supplier([
            'name' => 'Nordic Timber',
        ]);
        $supplier->id = 7;
        $supplier->created_at = now();
        $supplier->setAttribute('clt_layups_count', 3);

        $repository = Mockery::mock(SupplierRepositoryInterface::class, function (MockInterface $mock) use ($supplier): void {
            $mock->shouldReceive('getForExport')
                ->once()
                ->with('')
                ->andReturn(new EloquentCollection([$supplier]));
        });

        $service = new SupplierService($repository);
        $response = $service->exportCsv('');

        $this->assertInstanceOf(StreamedResponse::class, $response);
        $this->assertSame('text/csv', $response->headers->get('content-type'));
    }
}
