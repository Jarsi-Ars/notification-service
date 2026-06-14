<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\Channel;
use App\Services\Providers\EmailProviderMock;
use App\Services\Providers\ProviderFactory;
use App\Services\Providers\SmsProviderMock;
use Tests\TestCase;

class ProviderFactoryTest extends TestCase
{
    public function test_sms_channel_uses_sms_provider(): void
    {
        $provider = (new ProviderFactory())->getProviderByChannel(Channel::Sms);

        $this->assertInstanceOf(SmsProviderMock::class, $provider);
    }

    public function test_email_channel_uses_email_provider(): void
    {
        $provider = (new ProviderFactory())->getProviderByChannel(Channel::Email);

        $this->assertInstanceOf(EmailProviderMock::class, $provider);
    }
}
