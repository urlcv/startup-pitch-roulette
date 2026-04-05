<?php

declare(strict_types=1);

namespace URLCV\StartupPitchRoulette\Laravel;

use App\Tools\Contracts\ToolInterface;

class StartupPitchRouletteTool implements ToolInterface
{
    public function slug(): string
    {
        return 'startup-pitch-roulette';
    }

    public function name(): string
    {
        return 'Startup Pitch Roulette';
    }

    public function summary(): string
    {
        return 'Spin up a workplace startup idea by combining hiring pain, overbuilt solutions, and dubious monetisation from Seed Round to Unicorn.';
    }

    public function descriptionMd(): ?string
    {
        return <<<'MD'
## Startup Pitch Roulette

Generate a one-line startup pitch that sounds like it escaped from a founder's LinkedIn post.

Each spin combines three ingredients:

- a workplace or hiring problem
- a wildly overengineered solution
- a business model nobody asked for

### Modes

- **Seed Round**: almost plausible
- **Series A**: visibly overfunded
- **Unicorn**: fully detached from reality

### What you get

- a one-sentence pitch
- a fake valuation
- a fake investor quote
- LinkedIn-ready launch copy
- an optional "Would you fund this?" poll block

Everything runs in the browser. Shared URLs use a seed so the same ridiculous idea can be reproduced exactly.
MD;
    }

    public function categories(): array
    {
        return ['text', 'recruiting'];
    }

    public function tags(): array
    {
        return ['startup', 'pitch', 'generator', 'humour', 'linkedin', 'recruiting'];
    }

    public function inputSchema(): array
    {
        return [];
    }

    public function run(array $input): array
    {
        return [];
    }

    public function mode(): string
    {
        return 'frontend';
    }

    public function isAsync(): bool
    {
        return false;
    }

    public function isPublic(): bool
    {
        return true;
    }

    public function frontendView(): ?string
    {
        return 'startup-pitch-roulette::startup-pitch-roulette';
    }

    public function rateLimitPerMinute(): int
    {
        return 30;
    }

    public function cacheTtlSeconds(): int
    {
        return 0;
    }

    public function sortWeight(): int
    {
        return 94;
    }
}
