<?php

namespace App\Services\Classification;

use App\Ai\Agents\EmailClassifierAgent;
use App\Models\Email;
use App\Models\EmailClassification;
use Illuminate\Support\Str;
use Laravel\Ai\Responses\StructuredAgentResponse;

class EmailClassificationService
{
    public function __construct(
        protected EmailClassifierAgent $agent
    ) {}

    /**
     * Classify an email and attach the resulting classification to the email.
     * Finds or creates EmailClassification by slug for the email's team.
     */
    public function classify(Email $email): void
    {
        $text = $this->buildPromptText($email);
        if ($text === '') {
            return;
        }

        $response = $this->agent->prompt($text);

        if (! $response instanceof StructuredAgentResponse || ! isset($response->structured['category'])) {
            return;
        }

        $slug = Str::slug($response->structured['category']);
        $name = Str::title(str_replace('-', ' ', $slug));

        $classification = EmailClassification::firstOrCreate(
            [
                'team_id' => $email->team_id,
                'slug' => $slug,
            ],
            ['name' => $name]
        );

        $email->classifications()->syncWithoutDetaching([$classification->id]);
    }

    protected function buildPromptText(Email $email): string
    {
        $subject = $email->subject ?? '';
        $body = $email->body_text ?? strip_tags((string) $email->body_html) ?? '';
        $preview = Str::limit($body, 2000);

        return "Subject: {$subject}\n\nBody:\n{$preview}";
    }
}
