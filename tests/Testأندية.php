<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\ClubsController;
use App\Repository\ClubsRepository;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;

class TestClubs extends TestCase
{
    private $controller;
    private $repository;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->repository = $this->createMock(ClubsRepository::class);
        $this->controller = new ClubsController($this->repository);
    }

    public function testGetClubs(): void
    {
        $this->repository->expects($this->once())
            ->method('getAll')
            ->willReturn([
                ['id' => 1, 'name' => 'Club 1'],
                ['id' => 2, 'name' => 'Club 2'],
            ]);

        $response = $this->controller->getClubs();
        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals([
            ['id' => 1, 'name' => 'Club 1'],
            ['id' => 2, 'name' => 'Club 2'],
        ], json_decode($response->getBody()->getContents(), true));
    }

    public function testCreateClub(): void
    {
        $club = ['name' => 'Club 3'];
        $this->repository->expects($this->once())
            ->method('create')
            ->with($club)
            ->willReturn(['id' => 3]);

        $response = $this->controller->createClub($club);
        $this->assertEquals(201, $response->getStatusCode());
        $this->assertEquals(['id' => 3], json_decode($response->getBody()->getContents(), true));
    }

    public function testUpdateClub(): void
    {
        $club = ['id' => 1, 'name' => 'Club 1 Updated'];
        $this->repository->expects($this->once())
            ->method('update')
            ->with($club)
            ->willReturn(['id' => 1]);

        $response = $this->controller->updateClub($club);
        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals(['id' => 1], json_decode($response->getBody()->getContents(), true));
    }

    public function testDeleteClub(): void
    {
        $club = ['id' => 1];
        $this->repository->expects($this->once())
            ->method('delete')
            ->with($club);

        $response = $this->controller->deleteClub($club);
        $this->assertEquals(204, $response->getStatusCode());
    }
}



// ClubsController.php

namespace App\Controller;

use App\Repository\ClubsRepository;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class ClubsController
{
    private $repository;

    public function __construct(ClubsRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getClubs(): Response
    {
        $clubs = $this->repository->getAll();
        return new JsonResponse($clubs, 200);
    }

    public function createClub(Request $request): Response
    {
        $club = json_decode($request->getContent(), true);
        $club = $this->repository->create($club);
        return new JsonResponse($club, 201);
    }

    public function updateClub(Request $request): Response
    {
        $club = json_decode($request->getContent(), true);
        $club = $this->repository->update($club);
        return new JsonResponse($club, 200);
    }

    public function deleteClub(Request $request): Response
    {
        $club = json_decode($request->getContent(), true);
        $this->repository->delete($club);
        return new Response('', 204);
    }
}



// ClubsRepository.php

namespace App\Repository;

use PDO;

class ClubsRepository
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll(): array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM clubs');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function create(array $club): array
    {
        $stmt = $this->pdo->prepare('INSERT INTO clubs (name) VALUES (:name)');
        $stmt->execute(['name' => $club['name']]);
        return ['id' => $this->pdo->lastInsertId()];
    }

    public function update(array $club): array
    {
        $stmt = $this->pdo->prepare('UPDATE clubs SET name = :name WHERE id = :id');
        $stmt->execute(['name' => $club['name'], 'id' => $club['id']]);
        return ['id' => $club['id']];
    }

    public function delete(array $club): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM clubs WHERE id = :id');
        $stmt->execute(['id' => $club['id']]);
    }
}