<?php

namespace App\Filament\Pages;

use App\Http\Controllers\SharePointController;
use App\Models\Setting;
use App\Services\SharePointDiagnostics;
use Filament\Actions\Action;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Concerns\InteractsWithFormActions;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Schema;

class SharePointSetup extends Page implements HasForms
{
    use InteractsWithFormActions;
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-table-cells';

    protected static string $view = 'filament.pages.sharepoint-setup';

    protected static ?string $slug = 'sharepoint-setup';

    protected static ?string $title = 'SharePoint setup';

    protected static ?string $navigationLabel = 'SharePoint setup';

    protected static ?int $navigationSort = 90;

    public ?array $data = [];

    public static function canAccess(): bool
    {
        return auth()->check() && filter_var(env('SHAREPOINT_SETUP_ENABLED', true), FILTER_VALIDATE_BOOL);
    }

    public static function shouldRegisterNavigation(): bool
    {
        return static::canAccess();
    }

    public function mount(): void
    {
        abort_unless(static::canAccess(), 403);

        $this->form->fill($this->currentSettings());
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Laikinas SharePoint konfigūravimas')
                    ->description('Naudokite produkcijoje sheet’o ir Excel failo nustatymui. Kai baigsite, nustatykite SHAREPOINT_SETUP_ENABLED=false.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('sheet_name')
                            ->label('Naujo sheet pavadinimas')
                            ->required()
                            ->maxLength(31)
                            ->helperText('Bus sukurtas tame pačiame Excel dokumente. Senas „Automatizacija Klientas“ sheet’as nekeičiamas.')
                            ->columnSpanFull(),

                        TextInput::make('site_name')
                            ->label('SharePoint svetainė')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        TextInput::make('file_path')
                            ->label('Aplankas')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('file_name')
                            ->label('Failo pavadinimas')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('tenant_id')
                            ->label('Tenant ID')
                            ->maxLength(255),

                        TextInput::make('client_id')
                            ->label('Client ID')
                            ->maxLength(255),

                        TextInput::make('client_secret')
                            ->label('Client secret')
                            ->password()
                            ->revealable()
                            ->maxLength(255)
                            ->helperText('Palikite tuščią, jei nenorite keisti dabartinės reikšmės.')
                            ->dehydrated(fn (?string $state): bool => filled($state))
                            ->columnSpanFull(),
                    ]),
            ])
            ->statePath('data');
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Išsaugoti nustatymus')
                ->action('save'),
            Action::make('ensureSheet')
                ->label('Sukurti sheet SharePoint dokumente')
                ->color('success')
                ->action('ensureSheet'),
            Action::make('diagnose')
                ->label('Patikrinti ryšį')
                ->color('gray')
                ->action('diagnose'),
        ];
    }

    protected function hasFullWidthFormActions(): bool
    {
        return false;
    }

    public function save(): void
    {
        abort_unless(static::canAccess(), 403);

        $data = $this->form->getState();
        $this->storeSettings($data);

        Notification::make()
            ->success()
            ->title('Nustatymai išsaugoti')
            ->send();
    }

    public function ensureSheet(): void
    {
        abort_unless(static::canAccess(), 403);

        $this->storeSettings($this->form->getState());

        $controller = new SharePointController;
        $sheet = $controller->currentSheetName();

        if ($controller->ensureExportSheet()) {
            Notification::make()
                ->success()
                ->title('Sheet paruoštas')
                ->body('Duomenys bus rašomi į „'.$sheet.'“.')
                ->send();

            return;
        }

        Notification::make()
            ->danger()
            ->title('Nepavyko sukurti sheet')
            ->body($this->firstFailureDetail() ?? 'Patikrinkite SharePoint nustatymus.')
            ->send();
    }

    public function diagnose(): void
    {
        abort_unless(static::canAccess(), 403);

        $this->storeSettings($this->form->getState());

        $lines = [];
        $failed = false;

        foreach ((new SharePointDiagnostics)->run() as $step) {
            $lines[] = ($step['ok'] ? 'OK' : 'FAIL').' '.$step['step'].': '.$step['detail'];
            $failed = $failed || ! $step['ok'];
        }

        Notification::make()
            ->title($failed ? 'SharePoint patikra nepavyko' : 'SharePoint patikra sėkminga')
            ->body(implode("\n", $lines))
            ->{$failed ? 'danger' : 'success'}()
            ->send();
    }

    /**
     * @return array<string, string>
     */
    private function currentSettings(): array
    {
        if (! Schema::hasTable('settings')) {
            return [
                'sheet_name' => SharePointController::DEFAULT_EXCEL_SHEET_NAME,
            ];
        }

        $settings = Setting::query()
            ->where('scope', 'sharepoint')
            ->pluck('value', 'setting');

        return [
            'sheet_name' => (string) ($settings->get('sheet_name') ?: SharePointController::DEFAULT_EXCEL_SHEET_NAME),
            'site_name' => (string) ($settings->get('site_name') ?? ''),
            'file_path' => (string) ($settings->get('file_path') ?? ''),
            'file_name' => (string) ($settings->get('file_name') ?? ''),
            'tenant_id' => (string) ($settings->get('tenant_id') ?? ''),
            'client_id' => (string) ($settings->get('client_id') ?? ''),
            'client_secret' => '',
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function storeSettings(array $data): void
    {
        $keys = ['sheet_name', 'site_name', 'file_path', 'file_name', 'tenant_id', 'client_id', 'client_secret'];

        foreach ($keys as $key) {
            if ($key === 'client_secret' && ! filled($data[$key] ?? null)) {
                continue;
            }

            if (! array_key_exists($key, $data)) {
                continue;
            }

            Setting::query()->updateOrCreate(
                [
                    'scope' => 'sharepoint',
                    'setting' => $key,
                ],
                [
                    'value' => (string) $data[$key],
                ],
            );
        }
    }

    private function firstFailureDetail(): ?string
    {
        foreach ((new SharePointDiagnostics)->run() as $step) {
            if (! $step['ok']) {
                return $step['step'].': '.$step['detail'];
            }
        }

        return null;
    }
}
