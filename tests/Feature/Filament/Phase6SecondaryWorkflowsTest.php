<?php

namespace Tests\Feature\Filament;

use App\Filament\Resources\BrokerageLeadResource\Pages\ListBrokerageLeads;
use App\Filament\Resources\QuotationResource\Pages\ListQuotations;
use App\Filament\Resources\ServiceContractResource\Pages\ViewServiceContract;
use App\Models\Customer;
use App\Models\ServiceContract;
use App\Models\User;
use Livewire\Livewire;
use Tests\TestCase;

class Phase6SecondaryWorkflowsTest extends TestCase
{
    public function test_construction_contract_stage_progression_and_brokerage_lists_render(): void
    {
        $director = User::where('email', 'director@winwinsolutions.lk')->firstOrFail();
        $this->actingAs($director);

        $customer = Customer::create([
            'title' => 'Mr',
            'full_name' => 'Phase6 Construction Client',
            'nic_or_passport' => '95' . random_int(10000000, 99999999) . 'V',
            'phone_primary' => '077' . random_int(1000000, 9999999),
            'permanent_address' => 'Kandy',
        ]);

        $contract = ServiceContract::create([
            'customer_id' => $customer->id,
            'vertical' => 'Residential_Construction',
            'title' => 'Phase 6 Stage Stepper Test Build',
            'contract_value' => 2500000,
            'status' => 'Mobilizing',
        ]);

        try {
            Livewire::test(ListBrokerageLeads::class)->assertSuccessful();
            Livewire::test(ListQuotations::class)->assertSuccessful();

            Livewire::test(ViewServiceContract::class, ['record' => $contract->getRouteKey()])
                ->assertSuccessful()
                ->assertSee('Contract Progress')
                ->assertSee('Mobilizing')
                ->callAction('advance_contract_stage');

            $this->assertSame('In_Progress', $contract->fresh()->status);
        } finally {
            $contract->delete();
            $customer->forceDelete();
        }
    }
}
