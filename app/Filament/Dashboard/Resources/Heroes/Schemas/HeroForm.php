<?php

namespace App\Filament\Dashboard\Resources\Heroes\Schemas;

use App\Models\Page;
use Filament\Facades\Filament;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class HeroForm
{
  public static function configure(Schema $schema): Schema
  {
    return $schema
      ->components([
        Toggle::make('help')
          ->label('Ayuda con los campos')
          ->default(false)
          ->live()
          ->dehydrated(false)
          ->columnSpanFull(),
        TextInput::make('name')
          ->label('Nombre')
          ->helperText("Este es el nombre de la sección para que tu la identifiques. No es visible en tu sitio de internet.")
          ->required()
          ->columnSpanFull(),

        Section::make('Contenido')
          ->columns(1)
          ->schema([
            TextInput::make('meta.title')
              ->label('Título')
              ->helperText(fn ($get) => $get('help')
                ? 'Este es el título principal de la sección'
                : null
              )
              ->required(),
            TextInput::make('meta.subtitle')
              ->label('Subtítulo')
              ->helperText(fn ($get) => $get('help')
              ? 'El subtitulo es un texto secundario en la sección, puede usarse para poner información como el lema de la compañía, o un complemento al título' : null
            ),
            Textarea::make('meta.description')
              ->label('Descripción')
              ->rows(5)
              ->helperText(fn ($get) => $get('help')
                ? 'La descripción es el detalle de la sección, suele ser tan importante como el propio título'
                : null
              ),
            Select::make('meta.alignment')
              ->label('Alineación del contenido')
              ->helperText(fn ($get) =>
                $get('help')
                ? 'Selecciona la alineación del texto dentro del bloque'
                : null
              )
              ->options([
                'left' => 'Izquierda',
                'center' => 'Centro',
                'right' => 'Derecha',
              ])
              ->default('center'),
            Toggle::make('meta.claro')
              ->label('texto claro')
              ->helperText(fn ($get) => $get('help')
                ? 'Si la sección tiene un fondo oscuro, activa esta opción para que el color del texto sea claro y se pueda ver fácilmente'
                : null
              ),
          ])
          ->columnSpanFull(),

        Section::make('Fondo')
          ->columns(4)
          ->schema([
            Grid::make()
              ->columns(1)
              ->columnSpan(3)
              ->schema([
                FileUpload::make('meta.background_image')
                  ->label('Imagen de fondo')
                  ->helperText(fn ($get) =>
                    $get('help')
                    ? 'La imagen de fondo se mostrará detrás del contenido del bloque, deberá tener un tamaño máximo de 1MB. Ten en cuenta que la imagen se adapta al tamaño del bloque, prueba cómo se ve la imagen en diferentes dispositivos y haz los ajustes necesarios'
                    : null
                  )
                  ->image()
                  ->disk('public')
                  ->directory('blocks/hero')
                  ->visibility('public'),

                Select::make('meta.image_position')
                  ->label('Posición de imagen')
                  ->helperText(fn ($get) =>
                    $get('help')
                    ? 'Selecciona la posición de la imagen de fondo dentro del bloque'
                    : null
                  )
                  ->options([
                    'center' => 'Centro',
                    'top' => 'Superior',
                    'bottom' => 'Inferior',
                    'left' => 'Izquierda',
                    'right' => 'Derecha',
                  ])
                  ->default('center'),

                Toggle::make('meta.overlay')
                  ->label('Superposición oscura')
                  ->default(false)
                  ->helperText(fn (callable $get) => $get('help') ? 'Activa esta opción para añadir una superposición oscura sobre la imagen de fondo. Si lo haces, recomendamos que utilices un texto claro para que sea claramente visible' : null),
              ]),
            ColorPicker::make('meta.background_color')
              ->label('Color de fondo')
              ->helperText(fn ($get) =>
                $get('help')
                ? 'Indica el color de fondo del bloque, se usa si no existe una imagen de fondo'
                : null
              ),
          ])
          ->columnSpanFull(),

        Section::make('Botón')
          ->columns(3)
          ->columnSpanFull()
          ->schema([
            TextInput::make('meta.button_text')
              ->label('Texto del botón')
              ->helperText(fn ($get) => $get('help')
                ? 'Texto que se mostrará en el botón del bloque'
                : null
              )
              ->maxLength(255),

            Select::make('meta.button_url')
              ->label('Página de destino')
              ->placeholder('Selecciona una página')
              ->options(function (): array {
                $tenant = Filament::getTenant();

                if (! $tenant) {
                  return [];
                }

                return Page::query()
                  ->where('tenant_id', $tenant->id)
                  ->where('is_active', true)
                  ->orderBy('name')
                  ->get()
                  ->mapWithKeys(fn (Page $page) => [
                    url("/{$tenant->slug}/{$page->slug}") => $page->name,
                  ])
                  ->all();
              })
              ->searchable()
              ->preload(),

            Select::make('meta.button_style')
              ->label('Estilo del botón')
              ->options([
                'primary' => 'Principal',
                'secondary' => 'Secundario',
                'outline' => 'Contorno',
                'link' => 'Enlace',
              ])
              ->default('primary'),
          ])
      ]);
  }
}
