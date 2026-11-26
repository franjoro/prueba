<?php

namespace Tests\Feature;

use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use PDOException;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_agenda_shows_database_status_and_link_to_create(): void
    {
        DB::shouldReceive('select')->once()->with('SELECT 1')->andReturn([(object) ['1' => 1]]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Agenda')
            ->assertSee('Base de datos: conectada')
            ->assertSee('Tu agenda está vacía')
            ->assertSee('href="'.route('crear').'"', false);
    }

    public function test_agenda_shows_when_database_is_unavailable(): void
    {
        config(['session.driver' => 'database']);
        DB::shouldReceive('select')->once()->with('SELECT 1')->andThrow(
            new QueryException('mysql', 'SELECT 1', [], new PDOException('Connection failed'))
        );

        $this->get('/')
            ->assertOk()
            ->assertSee('Base de datos: sin conexión');
    }

    public function test_create_page_has_a_link_back_to_agenda(): void
    {
        $this->get('/crear')
            ->assertOk()
            ->assertSee('Nuevo registro')
            ->assertSee('href="'.route('agenda').'"', false);
    }
}
