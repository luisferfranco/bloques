<?php

namespace App\Filament\Dashboard\Pages;

use App\Models\Tenant;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\DB;

class CreateTenant extends Page
{
  protected static ?string $navigationLabel = 'Crear Nuevo Negocio';
  protected static string|BackedEnum|null $navigationIcon = 'lucide-toolbox';
  protected static ?string $title = 'Crear tenant';
  protected static ?int $navigationSort = 1;

  public ?array $data = [];

  public function mount(): void
  {
    $this->form->fill();
  }

  public function defaultForm(Schema $schema): Schema
  {
    return $schema
      ->statePath('data');
  }

  public function form(Schema $schema): Schema
  {
    return $schema
      ->components([
        TextInput::make('name')
          ->label('Nombre')
          ->required()
          ->maxLength(255),

        TextInput::make('slug')
          ->label('Slug')
          ->required()
          ->alphaDash()
          ->maxLength(255)
          ->unique(
            table: Tenant::class,
            column: 'slug',
          ),
      ]);
  }

  public function content(Schema $schema): Schema
  {
    return $schema
      ->components([
          Form::make([
              EmbeddedSchema::make('form'),
          ])
          ->id('form')
          ->livewireSubmitHandler('create')
          ->footer([
            Actions::make([
              Action::make('create')
                ->label('Crear tenant')
                ->submit('create'),
            ]),
          ]),
        ]);
  }

  public function create(): void
  {
    $data = $this->form->getState();

    $data['theme_version_id'] = 1;
    $data['meta'] = ['typography'  => [
                      'preset'    => 'inter',
                    ]];

    $tenant = DB::transaction(function () use ($data) {
      $tenant = Tenant::create($data);
      $tenant->users()->attach(auth()->id(), [
        'is_owner' => true,
      ]);
      $initialPages = ['inicio', 'nosotros', 'servicios', 'contacto'];

      foreach ($initialPages as $index => $page) {
        $p = $tenant->pages()->updateOrCreate([
          'slug'          => $page,
          'tenant_id'     => $tenant->id
        ], [
          'name'          => $page,
          'is_active'     => true,
          'is_system'     => $page == 'contacto',
          'sort_order'    => $index+1,
        ]);

        DB::update(
          'UPDATE pages SET tenant_id = ? WHERE id = ?',
          [$tenant->id, $p->id]
        );
      }

      return $tenant;
    });

    $this->redirect("/dashboard/{$tenant->slug}");
  }


}