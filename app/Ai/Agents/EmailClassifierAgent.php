<?php

namespace App\Ai\Agents;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\HasStructuredOutput;
use Laravel\Ai\Promptable;
use Stringable;

class EmailClassifierAgent implements Agent, HasStructuredOutput
{
    use Promptable;

    /**
     * Get the instructions that the agent should follow.
     */
    public function instructions(): Stringable|string
    {
        return 'You are an email classification assistant. Given the subject and body of an email, you must classify it into exactly one of the allowed categories. Respond only with the structured output.';
    }

    /**
     * Get the agent's structured output schema definition.
     *
     * @return array<string, \Illuminate\JsonSchema\Types\Type>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'category' => $schema->string()->required()->enum(['support', 'sales', 'newsletter', 'marketing', 'internal', 'other']),
            'confidence' => $schema->number()->required()->min(0)->max(1),
        ];
    }
}
