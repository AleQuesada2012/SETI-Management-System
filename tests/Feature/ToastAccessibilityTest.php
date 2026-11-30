<?php

// Platform (#257, WCAG 4.1.2): the close button of every toast has a name a screen reader can announce.

use App\Enums\SystemRole;

test('the toast of the sign-in layout has a Spanish name on its close button', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertSee('aria-label="Cerrar el aviso"', false);
});

test('the toast of the application layout has a Spanish name on its close button', function () {
    $this->actingAs(userWithRole(SystemRole::Administrador))
        ->get(route('spaces.index'))
        ->assertOk()
        ->assertSee('aria-label="Cerrar el aviso"', false);
});
