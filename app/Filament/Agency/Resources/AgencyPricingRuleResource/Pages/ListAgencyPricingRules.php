<?php

namespace App\Filament\Agency\Resources\AgencyPricingRuleResource\Pages;

use App\Filament\Agency\Resources\AgencyPricingRuleResource;
use App\Models\VehicleType;
use Filament\Actions;
use Filament\Facades\Filament;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListAgencyPricingRules extends ListRecords
{
    protected static string $resource = AgencyPricingRuleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        $companyId = Filament::getTenant()->id;

        $vehicleTypes = VehicleType::whereIn('id', function ($query) use ($companyId) {
            $query->select('vehicle_type_id')
                ->from('agency_vehicle_settings')
                ->where('company_id', $companyId);
        })->get();

        $tabs = [
            'all' => Tab::make('Tous'),
        ];

        foreach ($vehicleTypes as $type) {
            $tabs[$type->slug ?? 'vt_'.$type->id] = Tab::make($type->name)
                ->modifyQueryUsing(fn (Builder $query) => $query->where('vehicle_type_id', $type->id));
        }

        return $tabs;
    }
}
