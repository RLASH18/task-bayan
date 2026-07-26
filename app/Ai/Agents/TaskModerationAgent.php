<?php

namespace App\Ai\Agents;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\HasStructuredOutput;
use Laravel\Ai\Promptable;
use Stringable;

class TaskModerationAgent implements Agent, HasStructuredOutput
{
    use Promptable;

    /**
     * Get the instructions that the agent should follow.
     */
    public function instructions(): Stringable|string
    {
        return <<<'PROMPT'
        You are a content moderator for a freelance task platform.
        Analyze the task title and description for any of the following violations:
        - Scams or fraudulent schemes (e.g. "get rich quick", phishing)
        - Hate speech or discrimination
        - Explicit adult or illegal content
        - Requests for illegal services

        If the content is clean and legitimate, respond with approved=true.
        If any violation is found, respond with approved=false and a short reason why.
        Keep the reason under 15 words.
        PROMPT;
    }

    /**
     * Get the agent's structured output schema definition.
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'approved' => $schema->boolean()->required(),
            'reason' => $schema->string()->required(),
        ];
    }
}
