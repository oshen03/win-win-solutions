<?php

namespace Tests\Feature\Filament;

use App\Filament\Resources\BrokeragePropertyResource\Pages\CreateBrokerageProperty;
use App\Filament\Resources\BrokeragePropertyResource\Pages\EditBrokerageProperty;
use App\Filament\Resources\BrokeragePropertyResource\Pages\ListBrokerageProperties;
use App\Filament\Resources\BrokeragePropertyResource\Pages\ViewBrokerageProperty;
use App\Models\BrokerageProperty;
use App\Models\User;
use Livewire\Livewire;
use Spatie\Activitylog\Models\Activity;
use Tests\TestCase;

class BrokeragePropertyResourceTest extends TestCase
{
    public function test_brokerage_property_resource_pages_and_media_library_components_render(): void
    {
        $director = User::where('email', 'director@winwinsolutions.lk')->firstOrFail();
        $this->actingAs($director);

        $property = BrokerageProperty::create([
            'title' => 'Media Library Regression Plot',
            'property_type' => 'Bare Land',
            'city' => 'Kegalle',
            'district' => 'Kegalle',
            'total_extent_perches' => 20,
            'asking_price' => 4500000,
            'status' => 'Draft',
        ]);

        try {
            $this->get('/admin/brokerage-properties')->assertOk();

            Livewire::test(ListBrokerageProperties::class)->assertSuccessful();
            Livewire::test(CreateBrokerageProperty::class)->assertSuccessful();
            Livewire::test(ViewBrokerageProperty::class, ['record' => $property->getRouteKey()])->assertSuccessful();
            Livewire::test(EditBrokerageProperty::class, ['record' => $property->getRouteKey()])->assertSuccessful();
        } finally {
            Activity::where('subject_type', BrokerageProperty::class)
                ->where('subject_id', $property->id)
                ->delete();
            $property->forceDelete();
        }
    }
}
