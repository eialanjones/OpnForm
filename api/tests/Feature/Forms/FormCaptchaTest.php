<?php

it('create form with hcaptcha and raise validation issue', function () {
    $user = $this->actingAsUser();
    $workspace = $this->createUserWorkspace($user);
    $form = $this->createForm($user, $workspace, [
        'use_captcha' => true,
        'captcha_provider' => 'hcaptcha',
    ]);

    $this->postJson(route('forms.answer', $form->slug), [])
        ->assertStatus(422)
        ->assertJson([
            'message' => 'Please complete the captcha.',
            'errors' => [
                'h-captcha-response' => [
                    'Please complete the captcha.',
                ],
            ],
        ]);
});

it('create form with recaptcha and raise validation issue', function () {
    config([
        'services.re_captcha.site_key' => 'TEST_SITE_KEY',
        'services.re_captcha.secret_key' => 'TEST_SECRET',
    ]);
    $user = $this->actingAsUser();
    $workspace = $this->createUserWorkspace($user);
    $form = $this->createForm($user, $workspace, [
        'use_captcha' => true,
        'captcha_provider' => 'recaptcha',
    ]);

    $this->postJson(route('forms.answer', $form->slug), [])
        ->assertStatus(422)
        ->assertJson([
            'message' => 'Please complete the captcha.',
            'errors' => [
                'g-recaptcha-response' => [
                    'Please complete the captcha.',
                ],
            ],
        ]);
});

it('does not block submissions when the captcha provider has no keys configured', function (string $provider, string $service) {
    config([
        "services.{$service}.site_key" => null,
        "services.{$service}.secret_key" => null,
    ]);
    $user = $this->actingAsUser();
    $workspace = $this->createUserWorkspace($user);
    $form = $this->createForm($user, $workspace, [
        'use_captcha' => true,
        'captcha_provider' => $provider,
    ]);

    $this->postJson(route('forms.answer', $form->slug), $this->generateFormSubmissionData($form))
        ->assertSuccessful()
        ->assertJson([
            'type' => 'success',
            'message' => 'Form submission saved.',
        ]);
})->with([
    'hcaptcha' => ['hcaptcha', 'h_captcha'],
    'recaptcha' => ['recaptcha', 're_captcha'],
]);

it('does not require the captcha when the secret key is missing', function () {
    config([
        'services.h_captcha.site_key' => 'TEST_SITE_KEY',
        'services.h_captcha.secret_key' => null,
    ]);
    $user = $this->actingAsUser();
    $workspace = $this->createUserWorkspace($user);
    $form = $this->createForm($user, $workspace, [
        'use_captcha' => true,
        'captcha_provider' => 'hcaptcha',
    ]);

    $this->postJson(route('forms.answer', $form->slug), $this->generateFormSubmissionData($form))
        ->assertSuccessful();
});
