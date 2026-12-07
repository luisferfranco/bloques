<?php

namespace Database\Seeders;

use App\Models\PageType;
use App\Models\Tenant;
use App\Services\TenantService;
use Illuminate\Database\Seeder;

class TenantSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    $tenantService = new TenantService();
    $tenant = $tenantService->createTenant('Default Tenant', 'default-tenant', 1);
  }
}
