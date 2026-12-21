<?php

use App\Models\Customer;
use App\Models\CustomerContact;
use App\Models\CustomerNotes;
use App\Models\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('customer factories create individual and company customers for a tenant', function () {
    $tenant = Tenant::create([
        'name' => 'CRM Tenant',
        'slug' => 'crm-tenant',
    ]);

    $individual = Customer::factory()
        ->for($tenant, 'tenant')
        ->individual()
        ->create();

    $company = Customer::factory()
        ->for($tenant, 'tenant')
        ->company()
        ->create();

    expect($individual->type)->toBe('individual')
        ->and($individual->name)->not->toBeNull()
        ->and($individual->company_name)->toBeNull()
        ->and($individual->display_name)->toBe($individual->name)
        ->and($company->type)->toBe('company')
        ->and($company->name)->toBeNull()
        ->and($company->company_name)->not->toBeNull()
        ->and($company->trade_name)->not->toBeNull()
        ->and($company->preferred_contact)->not->toBeNull()
        ->and($company->isCompany())->toBeTrue()
        ->and($company->tenant->is($tenant))->toBeTrue();
});

test('customer notes and contacts are related to the customer and tenant', function () {
    $tenant = Tenant::create([
        'name' => 'CRM Tenant',
        'slug' => 'crm-tenant',
    ]);

    $company = Customer::factory()
        ->for($tenant, 'tenant')
        ->company()
        ->create();

    $contact = CustomerContact::factory()
        ->for($company)
        ->primary()
        ->create();

    $note = CustomerNotes::factory()
        ->for($company)
        ->for($tenant, 'tenant')
        ->call()
        ->create();

    expect($company->contacts)->toHaveCount(1)
        ->and($company->contacts->first()->is($contact))->toBeTrue()
        ->and($contact->is_primary)->toBeTrue()
        ->and($company->interactionNotes)->toHaveCount(1)
        ->and($company->interactionNotes->first()->is($note))->toBeTrue()
        ->and($note->type)->toBe('call')
        ->and($note->tenant->is($tenant))->toBeTrue();
});
