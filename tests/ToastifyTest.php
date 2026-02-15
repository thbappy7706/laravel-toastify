<?php

namespace Toastify\Laravel\Tests;

use Toastify\Laravel\Facades\Toastify;

class ToastifyTest extends TestCase
{
    /** @test */
    public function it_can_create_success_toast(): void
    {
        Toastify::success('Test message');

        $toasts = Toastify::getToasts();

        $this->assertCount(1, $toasts);
        $this->assertEquals('success', $toasts[0]['type']);
        $this->assertEquals('Test message', $toasts[0]['message']);
    }

    /** @test */
    public function it_can_create_error_toast(): void
    {
        Toastify::error('Error message');

        $toasts = Toastify::getToasts();

        $this->assertCount(1, $toasts);
        $this->assertEquals('error', $toasts[0]['type']);
        $this->assertEquals('Error message', $toasts[0]['message']);
    }

    /** @test */
    public function it_can_create_toast_with_custom_options(): void
    {
        Toastify::info('Info message', [
            'position' => 'bottom-left',
            'autoClose' => 3000,
            'transition' => 'slide',
        ]);

        $toasts = Toastify::getToasts();

        $this->assertCount(1, $toasts);
        $this->assertEquals('info', $toasts[0]['type']);
        $this->assertEquals('bottom-left', $toasts[0]['position']);
        $this->assertEquals(3000, $toasts[0]['autoClose']);
        $this->assertEquals('slide', $toasts[0]['transition']);
    }

    /** @test */
    public function it_can_create_multiple_toasts(): void
    {
        Toastify::success('First toast');
        Toastify::error('Second toast');
        Toastify::warning('Third toast');

        $toasts = Toastify::getToasts();

        $this->assertCount(3, $toasts);
    }

    /** @test */
    public function it_can_clear_toasts(): void
    {
        Toastify::success('Test message');
        $this->assertCount(1, Toastify::getToasts());

        Toastify::clear();
        $this->assertCount(0, Toastify::getToasts());
    }

    /** @test */
    public function it_uses_default_config_values(): void
    {
        Toastify::default('Test message');

        $toasts = Toastify::getToasts();

        $this->assertEquals('top-right', $toasts[0]['position']);
        $this->assertEquals('bounce', $toasts[0]['transition']);
        $this->assertEquals(5000, $toasts[0]['autoClose']);
    }

    /** @test */
    public function it_generates_unique_ids_for_toasts(): void
    {
        Toastify::success('First');
        Toastify::success('Second');

        $toasts = Toastify::getToasts();

        $this->assertNotEquals($toasts[0]['id'], $toasts[1]['id']);
    }

    protected function tearDown(): void
    {
        Toastify::clear();
        parent::tearDown();
    }
}
