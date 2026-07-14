<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use App\Controller\حتفالاتController;
use App\Repository\حتفالاتRepository;
use App\Entity\حتفالات;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;
use Symfony\Component\HttpFoundation\JsonResponse;

class Testإحتفالات extends TestCase
{
    private $controller;
    private $repository;
    private $router;
    private $request;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(حتفالاتRepository::class);
        $this->router = $this->createMock(RouterInterface::class);
        $this->request = $this->createMock(Request::class);

        $this->controller = new حتفالاتController($this->repository, $this->router);
    }

    public function testGetAll()
    {
        $expectedResponse = new JsonResponse(['data' => []]);
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn([]);

        $response = $this->controller->getAll($this->request);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testGetById()
    {
        $expectedResponse = new JsonResponse(['data' => []]);
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(new حتفالات());

        $response = $this->controller->getById($this->request, 1);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testPost()
    {
        $expectedResponse = new JsonResponse(['message' => 'حتفالات created successfully']);
        $this->repository->expects($this->once())
            ->method('save')
            ->with(new حتفالات());

        $this->request->expects($this->once())
            ->method('request')
            ->willReturn(['name' => 'Test Event']);

        $response = $this->controller->post($this->request);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testPut()
    {
        $expectedResponse = new JsonResponse(['message' => 'حتفالات updated successfully']);
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(new حتفالات());

        $this->request->expects($this->once())
            ->method('request')
            ->willReturn(['name' => 'Updated Test Event']);

        $response = $this->controller->put($this->request, 1);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testDelete()
    {
        $expectedResponse = new JsonResponse(['message' => 'حتفالات deleted successfully']);
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(new حتفالات());

        $response = $this->controller->delete($this->request, 1);
        $this->assertEquals($expectedResponse, $response);
    }
}



// حتفالاتController.php
namespace App\Controller;

use App\Repository\حتفالاتRepository;
use App\Entity\حتفالات;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;

class حتفالاتController
{
    private $repository;
    private $router;

    public function __construct(حتفالاتRepository $repository, RouterInterface $router)
    {
        $this->repository = $repository;
        $this->router = $router;
    }

    public function getAll(Request $request)
    {
        $data = $this->repository->findAll();
        return new JsonResponse(['data' => $data]);
    }

    public function getById(Request $request, $id)
    {
        $data = $this->repository->find($id);
        return new JsonResponse(['data' => $data]);
    }

    public function post(Request $request)
    {
        $data = $request->request->all();
        $this->repository->save(new حتفالات($data));
        return new JsonResponse(['message' => 'حتفالات created successfully']);
    }

    public function put(Request $request, $id)
    {
        $data = $request->request->all();
        $this->repository->find($id)->update($data);
        return new JsonResponse(['message' => 'حتفالات updated successfully']);
    }

    public function delete(Request $request, $id)
    {
        $this->repository->find($id)->delete();
        return new JsonResponse(['message' => 'حتفالات deleted successfully']);
    }
}



// حتفالاتRepository.php
namespace App\Repository;

use App\Entity\حتفالات;

class حتفالاتRepository
{
    public function findAll()
    {
        // Implement logic to fetch all حتفالات from database
    }

    public function find($id)
    {
        // Implement logic to fetch حتفالات by id from database
    }

    public function save(حتفالات $entity)
    {
        // Implement logic to save حتفالات to database
    }

    public function update(حتفالات $entity)
    {
        // Implement logic to update حتفالات in database
    }

    public function delete(حتفالات $entity)
    {
        // Implement logic to delete حتفالات from database
    }
}



// حتفالات.php
namespace App\Entity;

class حتفالات
{
    private $id;
    private $name;

    public function __construct($data)
    {
        $this->id = $data['id'] ?? null;
        $this->name = $data['name'] ?? null;
    }

    public function update($data)
    {
        $this->name = $data['name'] ?? null;
    }

    public function delete()
    {
        // Implement logic to delete حتفالات from database
    }
}