<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\ActivitesController;
use App\Repository\ActivitesRepository;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;

class TestActivites extends TestCase
{
    private $activitesController;
    private $activitesRepository;
    private $router;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(\PDO::class);
        $this->activitesRepository = $this->createMock(ActivitesRepository::class);
        $this->router = $this->createMock(RouterInterface::class);
        $this->activitesController = new ActivitesController($this->activitesRepository, $this->router);
    }

    public function testGetActivites()
    {
        $this->pdo->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM activites')
            ->willReturn($this->createMock(\PDOStatement::class));

        $request = new Request();
        $response = $this->activitesController->getActivites($request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testPostActivites()
    {
        $data = ['name' => 'Activite 1', 'description' => 'Description 1'];
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO activites (name, description) VALUES (:name, :description)')
            ->willReturn($this->createMock(\PDOStatement::class));

        $request = new Request([], [], ['name' => $data['name'], 'description' => $data['description']]);
        $response = $this->activitesController->postActivites($request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testPutActivites()
    {
        $data = ['id' => 1, 'name' => 'Activite 1', 'description' => 'Description 1'];
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE activites SET name = :name, description = :description WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $request = new Request([], [], ['id' => $data['id'], 'name' => $data['name'], 'description' => $data['description']]);
        $response = $this->activitesController->putActivites($request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testDeleteActivites()
    {
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM activites WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $request = new Request([], [], ['id' => 1]);
        $response = $this->activitesController->deleteActivites($request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}