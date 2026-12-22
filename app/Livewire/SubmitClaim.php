<?php

namespace App\Livewire;

use App\Mail\FormFilledNotificationMail;
use App\Models\Claim;
use App\Models\User;
use App\Rules\ValidBankCardExpiry;
use App\Rules\ValidBankCardNumber;
use App\Services\MicrosoftGraphMailService;
use App\Support\BankCardExpiry;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\HtmlString;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Throwable;

class SubmitClaim extends Component implements HasForms
{
    use InteractsWithForms;

    public ?array $data = [];

    public bool $submitted = false;

    /** @var list<string> */
    public array $formErrors = [];

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make()
                    ->description('Prašome užpildyti visus privalomus laukus.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('first_name')->label('Vardas')->required(),
                        TextInput::make('last_name')->label('Pavardė')->required(),

                        TextInput::make('repair_vehicle_plates')
                            ->label('Remontuojamo automobilio valstybiniai numeriai')
                            ->required()
                            ->columnSpanFull(),

                        TextInput::make('claim_number')
                            ->label('Žalos numeris')
                            ->required()
                            ->columnSpanFull(),

                        TextInput::make('rental_vehicle_make')
                            ->label('Nuomojamo automobilio markė')
                            ->required(),

                        TextInput::make('rental_vehicle_model')
                            ->label('Nuomojamo automobilio modelis')
                            ->required(),

                        TextInput::make('rental_vehicle_plates')
                            ->label('Nuomojamo automobilio valstybinis numeris')
                            ->required()
                            ->columnSpanFull(),

                        TextInput::make('odometer_start')
                            ->label('Odometro rodmenys/kilometražas nuomos pradžioje')
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->required()
                            ->extraInputAttributes([
                                'inputmode' => 'numeric',
                            ]),

                        TextInput::make('fuel_level_start')
                            ->label('Degalų lygis bake nuomos pradžioje')
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->maxValue(8)
                            ->suffix('/8')
                            ->required()
                            ->extraInputAttributes([
                                'inputmode' => 'numeric',
                            ])
                            ->validationMessages([
                                'min_value' => 'Degalų lygis turi būti skaičius nuo 0 iki 8.',
                                'max_value' => 'Degalų lygis turi būti skaičius nuo 0 iki 8.',
                                'integer' => 'Degalų lygis turi būti skaičius nuo 0 iki 8.',
                            ]),

                        TextInput::make('personal_code')
                            ->label('Asmens kodas')
                            ->required()
                            ->length(11)
                            ->regex('/^\d{11}$/')
                            ->validationMessages([
                                'length' => 'Asmens kodas turi būti 11 skaitmenų.',
                                'regex' => 'Asmens kodas turi būti 11 skaitmenų.',
                            ]),

                        DatePicker::make('birth_date')
                            ->label('Gimimo data')
                            ->required()
                            ->maxDate(now()->subYears(18))
                            ->validationMessages([
                                'before_or_equal' => 'Amžius turi būti ne mažesnis nei 18 metų.',
                            ]),

                        TextInput::make('license_number')
                            ->label('Vairuotojo pažymėjimo Nr.')
                            ->required()
                            ->regex('/^\d+$/')
                            ->validationMessages([
                                'regex' => 'Vairuotojo pažymėjimo numerį gali sudaryti tik skaitmenys.',
                            ]),
                        DatePicker::make('license_expires_at')
                            ->label('Pažymėjimo galiojimas')
                            ->required()
                            ->minDate(now()->addWeek()->startOfDay())
                            ->validationMessages([
                                'after_or_equal' => 'Pažymėjimo privalo galioti bent savaitę.',
                            ]),

                        TextInput::make('id_or_passport_number')
                            ->label('ID arba paso numeris')
                            ->required(),

                        DatePicker::make('id_or_passport_expires_at')
                            ->label('ID arba paso galiojimas (iki)')
                            ->required(),

                        TextInput::make('bank_card_number')
                            ->label('Banko kortelės numeris')
                            ->placeholder('xxxx xxxx xxxx xxxx')
                            ->required()
                            ->rules([new ValidBankCardNumber()])
                            ->extraInputAttributes([
                                'inputmode' => 'numeric',
                                'autocomplete' => 'cc-number',
                            ])
                            ->dehydrateStateUsing(fn (?string $state): ?string => filled($state)
                                ? preg_replace('/\D/', '', $state)
                                : null),

                        TextInput::make('bank_card_expires_at')
                            ->label('Banko kortelės galiojimas')
                            ->placeholder('MM/YY')
                            ->required()
                            ->maxLength(5)
                            ->mask('99/99')
                            ->rules([new ValidBankCardExpiry()])
                            ->extraInputAttributes([
                                'inputmode' => 'numeric',
                                'autocomplete' => 'cc-exp',
                            ])
                            ->dehydrateStateUsing(fn (?string $state): ?string => BankCardExpiry::toStoredDate($state)),

                        TextInput::make('address')->label('Gyvenamosios vietos adresas')->required()->columnSpanFull(),

                        TextInput::make('phone')->label('Telefonas')->tel()->placeholder('+370')->required(),
                        TextInput::make('email')->label('El. paštas')->email()->required(),

                        Grid::make(2)
                            ->schema([
                                DatePicker::make('rental_start')
                                    ->label('Nuomos pradžia')
                                    ->required()
                                    ->live()
                                    ->afterStateUpdated(fn ($state, callable $set) => $set('rental_end', null)),

                                DatePicker::make('rental_end')
                                    ->label('Nuomos pabaiga')
                                    ->after('rental_start')
                                    ->validationMessages([
                                        'after' => 'Pabaigos data turi būti vėlesnė už pradžios datą.',
                                    ]),
                            ]),

                        FileUpload::make('documents')
                            ->label('Nuotraukos')
                            ->multiple()
                            ->image()
                            ->directory('claims')
                            ->columnSpanFull()
                            ->nullable(),

                        Checkbox::make('privacy_accepted')
                            ->label(new HtmlString(
                                'Sutinku su <a href="http://sitandgo.lt/privatumo-politika" target="_blank" rel="noopener noreferrer" class="underline text-[rgb(31,52,70)] hover:text-[rgb(41,62,80)]">Privatumo politika</a>*'
                            ))
                            ->accepted()
                            ->required()
                            ->dehydrated(false)
                            ->columnSpanFull()
                            ->validationMessages([
                                'accepted' => 'Privalote sutikti su privatumo politika.',
                            ]),
                    ]),
            ])
            ->statePath('data')
            ->model(Claim::class);
    }

    public function create(): void
    {
        $this->formErrors = [];

        try {
            $data = $this->form->getState();
        } catch (ValidationException $exception) {
            $this->formErrors = collect($exception->errors())->flatten()->unique()->values()->all();
            $this->dispatch('form-validation-failed');

            throw $exception;
        }

        try {
            $claim = Claim::create($data);
            $this->submitted = true;

            $notificationRecipients = User::query()
                ->where('send_notifications', true)
                ->pluck('email')
                ->filter()
                ->values()
                ->all();

            if ($notificationRecipients !== []) {
                try {
                    app(MicrosoftGraphMailService::class)->send(
                        new FormFilledNotificationMail($claim),
                        $notificationRecipients,
                    );
                } catch (Throwable $e) {
                    Log::error('Claim saved but notification email failed', [
                        'claim_id' => $claim->id,
                        'message' => $e->getMessage(),
                    ]);
                }
            }
        } catch (Throwable $e) {
            Log::error('Claim submit failed', ['message' => $e->getMessage()]);
            $this->formErrors = ['Nepavyko išsaugoti duomenų. Bandykite dar kartą arba susisiekite su mumis.'];
            $this->dispatch('form-validation-failed');
        }
    }

    public function render()
    {
        return view('livewire.submit-claim');
    }
}
