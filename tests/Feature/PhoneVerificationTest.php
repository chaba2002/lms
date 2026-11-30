<?php

use App\Models\PhoneOtp;
use App\Models\User;
use App\Services\PhoneOtpService;
use App\Services\Sms\SmsGateway;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\ValidationException;

uses(RefreshDatabase::class);

test('a failed sms send does not leave an active otp behind', function () {
    $user = User::factory()->create([
        'phone' => '255712345678',
        'phone_verified_at' => null,
    ]);

    $sms = Mockery::mock(SmsGateway::class);
    $sms->shouldReceive('send')->once()->andThrow(new RuntimeException('Provider unavailable'));
    app()->instance(SmsGateway::class, $sms);

    expect(fn () => app(PhoneOtpService::class)->send($user))
        ->toThrow(RuntimeException::class, 'Provider unavailable');

    expect(PhoneOtp::where('user_id', $user->id)->exists())->toBeFalse();
});

test('phone verification page shows sms delivery errors without redirecting', function () {
    $user = User::factory()->create([
        'phone' => '255712345678',
        'phone_verified_at' => null,
    ]);

    $sms = Mockery::mock(SmsGateway::class);
    $sms->shouldReceive('send')->once()->andThrow(
        ValidationException::withMessages(['code' => 'Beem delivery failed'])
    );
    app()->instance(SmsGateway::class, $sms);

    $this->actingAs($user)
        ->get(route('phone.verify'))
        ->assertOk()
        ->assertSee('Beem delivery failed');

    expect(PhoneOtp::where('user_id', $user->id)->exists())->toBeFalse();
});

test('admin contact messages route is available for its existing menu item', function () {
    expect(Route::has('admin.messages.index'))->toBeTrue();
});
