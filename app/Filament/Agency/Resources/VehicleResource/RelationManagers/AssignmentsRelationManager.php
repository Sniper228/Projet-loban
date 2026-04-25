<?php

namespace App\Filament\Agency\Resources\VehicleResource\RelationManagers;

use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Facades\Filament;

class AssignmentsRelationManager extends RelationManager
{
    protected static string $relationship = 'assignments';
    protected static ?string $title = 'Affectations de porteur';
    protected static ?string $label = 'Affectation';
    protected static ?string $tenantOwnershipRelationshipName = 'company';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                \Filament\Forms\Components\Select::make('pilote_id')
                    ->label('Pilote')
                    ->required()
                    ->searchable()
                    ->preload()

                    ->relationship(
                        name: 'pilote',
                        titleAttribute: 'full_name',

                        modifyQueryUsing: function (Builder $query) {
                            $company = Filament::getTenant();
                            if ($company) {
                                $query->whereHas('driverContracts', function ($q) use ($company) {
                                    $q->where('company_id', $company->id)
                                        ->where('status', 'active')
                                        ->whereNull('end_date');
                                });
                            }
                        }
                    )
                    ->getOptionLabelFromRecordUsing(fn(Model $record) => "{$record->code} - {$record->full_name}")
                    ->searchable(['full_name', 'code']),

            ])->columns(1);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('pilote.full_name')
            ->columns([
                Tables\Columns\TextColumn::make('pilote.code'),
                Tables\Columns\TextColumn::make('pilote.full_name'),
                Tables\Columns\TextColumn::make('start_date')->label('Début')->date(),
                Tables\Columns\TextColumn::make('end_date')->label('Fin')->date()->sortable(),
                Tables\Columns\TextColumn::make('status'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->label('Attribuer un porteur')
                    ->mutateFormDataUsing(function (array $data, RelationManager $livewire) {
                        $vehicle = $livewire->ownerRecord;
                        return [
                            ...$data,
                            'vehicle_id' => $vehicle->id,
                            'company_id' => $vehicle->company_id,
                            'start_date' => now(),
                            'status' => 'active',
                        ];
                    }),
            ])
            ->actions([
                // Tables\Actions\EditAction::make(),
                // Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
