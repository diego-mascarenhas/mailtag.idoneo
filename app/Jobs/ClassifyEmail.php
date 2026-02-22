<?php

namespace App\Jobs;

use App\Models\Email;
use App\Services\Classification\EmailClassificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ClassifyEmail implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Email $email
    ) {}

    public function handle(EmailClassificationService $service): void
    {
        $service->classify($this->email);
    }
}
