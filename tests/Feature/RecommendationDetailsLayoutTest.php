<?php

use App\Models\Recommendation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('recommendation details groups the record into readable sections', function () {
    $user = User::factory()->create();

    $recommendation = Recommendation::query()->create([
        'user_id' => $user->id,
        'project_name' => 'Campus Gaming Hub',
        'project_type' => 'mobile application',
        'selected_features' => ['real_time_chat', 'payments'],
        'team_size' => 4,
        'complexity' => 'medium',
        'preferred_platform' => 'mobile',
        'development_experience' => 'intermediate',
        'timeline' => 'medium',
        'project_goal' => 'Build a campus gaming community with live matches.',
        'scalability_needs' => 'high',
        'security_requirements' => 'standard',
        'performance_requirements' => 'high',
        'budget_constraints' => 'low',
        'maintenance_expectations' => 'medium',
        'deployment_preference' => 'shared_hosting',
        'recommended_language' => 'TypeScript',
        'recommended_framework' => 'Next.js',
        'recommended_sdlc_model' => 'Agile',
        'confidence_score' => 86,
        'explanations' => [
            'language_reason' => 'TypeScript keeps the mobile client and API contract in one language.',
            'framework_reason' => 'Next.js covers the companion web surface and API routes.',
            'sdlc_reason' => 'Agile fits a campus project whose features will change during the term.',
            'why_not_this' => ['A native-only stack would slow the companion site.'],
        ],
        'alternative_stacks' => [],
        'risk_analysis' => [],
        'skill_gap_analysis' => [],
        'roadmap' => [
            ['phase' => 'Phase 1', 'task' => 'Planning', 'description' => 'Define the match flow.'],
        ],
    ]);

    $content = $this->actingAs($user)
        ->get(route('recommendation.show', $recommendation))
        ->assertOk()
        ->assertSee('Recommendation Details', false)
        ->assertSee('Campus Gaming Hub', false)
        ->assertSee('TypeScript', false)
        ->assertSee('Next.js', false)
        ->assertSee('Project Summary', false)
        ->assertSee('Project goal', false)
        ->assertSee('Build a campus gaming community with live matches.', false)
        ->assertSee('Selected features', false)
        ->assertSee('Real time chat', false)
        ->assertSee('Constraints', false)
        ->assertSee('Shared hosting', false)
        ->assertSee('Saved Recommendation', false)
        ->assertSee('Language reason', false)
        ->assertSee('TypeScript keeps the mobile client and API contract in one language.', false)
        ->assertSee('1 phase', false)
        ->assertSee('On this record', false)
        ->getContent();

    $overview = strpos($content, 'id="overview"');
    $decision = strpos($content, 'id="decision"');
    $alternatives = strpos($content, 'id="alternatives"');
    $tradeoffs = strpos($content, 'id="tradeoffs"');
    $skills = strpos($content, 'id="skills"');
    $roadmap = strpos($content, 'id="roadmap"');
    $research = strpos($content, 'id="research-support"');
    $feedback = strpos($content, 'id="feedback"');

    expect($overview)->not->toBeFalse()
        ->and($decision)->toBeGreaterThan($overview)
        ->and($alternatives)->toBeGreaterThan($decision)
        ->and($tradeoffs)->toBeGreaterThan($alternatives)
        ->and($skills)->toBeGreaterThan($tradeoffs)
        ->and($roadmap)->toBeGreaterThan($skills)
        ->and($research)->toBeGreaterThan($roadmap)
        ->and($feedback)->toBeGreaterThan($research);
});

test('recommendation details turns a numbered project goal into a scannable list', function () {
    $user = User::factory()->create();

    $recommendation = Recommendation::query()->create([
        'user_id' => $user->id,
        'project_name' => 'Online Gaming',
        'project_type' => 'web application',
        'selected_features' => ['chat'],
        'team_size' => 4,
        'complexity' => 'medium',
        'preferred_platform' => 'web',
        'development_experience' => 'intermediate',
        'timeline' => 'medium',
        'project_goal' => 'Build an online game. Specific goals: 1. Let players compete in real time. 2. Keep the interface easy to navigate.',
        'recommended_language' => 'TypeScript',
        'recommended_framework' => 'NestJS',
        'recommended_sdlc_model' => 'Waterfall',
        'confidence_score' => 88,
        'explanations' => [],
        'alternative_stacks' => [],
        'risk_analysis' => [],
        'skill_gap_analysis' => [],
        'roadmap' => [],
    ]);

    $this->actingAs($user)
        ->get(route('recommendation.show', $recommendation))
        ->assertOk()
        ->assertSee('Build an online game. Specific goals:', false)
        ->assertSee('Let players compete in real time.', false)
        ->assertSee('Keep the interface easy to navigate.', false)
        ->assertSee('Why this match', false)
        ->assertSee('Review decision', false)
        ->assertSee('x-show="current === \'#overview\'"', false)
        ->assertSee('x-show="current === \'#decision\'"', false)
        ->assertSee('x-show="current === \'#feedback\'"', false)
        ->assertSee('The recommendation', false)
        ->assertSee('Project inputs', false)
        ->assertSee('Compare options', false)
        ->assertSee('Plan the build', false)
        ->assertSee('Research and feedback', false);
});
