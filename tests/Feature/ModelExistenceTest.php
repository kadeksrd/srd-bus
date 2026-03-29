<?php
 
namespace Tests\Feature;
 
use App\Models\Setting;
use App\Services\TrackingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
 
class ModelExistenceTest extends TestCase
{
    /**
     * A basic feature test to verify that the Setting model exists and can be queried.
     */
    public function test_setting_model_exists_and_service_instantiates(): void
    {
        // This will trigger the class loader for App\Models\Setting
        $this->assertTrue(class_exists(Setting::class));
 
        // This will trigger the TrackingService constructor which uses Setting::where(...)
        // Even if there's no data, it shouldn't throw "Class not found"
        $service = new TrackingService();
        $this->assertInstanceOf(TrackingService::class, $service);
    }
 
    /**
     * Verify that all missing models are now available.
     */
    public function test_all_missing_models_exist(): void
    {
        $this->assertTrue(class_exists(\App\Models\Setting::class));
        $this->assertTrue(class_exists(\App\Models\Review::class));
        $this->assertTrue(class_exists(\App\Models\Promo::class));
        $this->assertTrue(class_exists(\App\Models\PromoUsage::class));
        $this->assertTrue(class_exists(\App\Models\SeatHold::class));
    }
}
