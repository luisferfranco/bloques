<?php

namespace App\Services;

use App\Models\Tenant;

class TenantService
{
  public function createTenant($taller, $slug, $userId)
  {
    $tenant = Tenant::where('slug', $slug)->first();
    if ($tenant) {
      return $tenant;
    }

    $tenant = Tenant::create([
      'slug'              => $slug,
      'name'              => $taller,
      'theme_version_id'  => 1,
      'meta'              => ['typography' => ['preset' => 'inter']],
      'is_active'         => true,
    ]);
    $tenant->users()->attach($userId, ['is_owner' => true]);

    $initialPages = ['inicio', 'nosotros', 'servicios', 'contacto'];
    foreach ($initialPages as $index => $page) {
      $tenant->pages()->updateOrCreate([
        'slug'          => $page,
      ], [
        'name'          => $page,
        'is_active'     => true,
        'is_system'     => $page == 'contacto',
        'sort_order'    => $index+1,
      ]);
    }

    return $tenant;
  }
}
