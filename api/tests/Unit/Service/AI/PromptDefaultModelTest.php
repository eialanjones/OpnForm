<?php

use App\Service\AI\Prompts\Form\CheckSpamFormPrompt;
use App\Service\AI\Prompts\Integration\CheckSpamEmailIntegrationPrompt;
use App\Service\AI\Prompts\Prompt;
use App\Service\OpenAi\GptCompleter;

it('uses gpt-6-luna in every fixed-model prompt', function (string $class) {
    expect((new ReflectionClass($class))->getDefaultProperties()['model'])->toBe('gpt-6-luna');
})->with([
    Prompt::class,
    CheckSpamFormPrompt::class,
    CheckSpamEmailIntegrationPrompt::class,
]);

it('sends the default completer model as a reasoning model', function () {
    expect(GptCompleter::AI_MODEL)->toBe('gpt-6-luna')
        ->and(GptCompleter::isReasoningModel(GptCompleter::AI_MODEL))->toBeTrue();
});
