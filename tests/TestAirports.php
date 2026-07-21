<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\AirportsController;
use App\Repository\AirportsRepository;
use App\Service\AirportsService;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;

class TestAirports extends TestCase
{
    private $airportsController;
    private $airportsRepository;
    private $airportsService;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->airportsRepository = $this->createMock(AirportsRepository::class);
        $this->airportsService = $this->createMock(AirportsService::class);
        $this->airportsController = new AirportsController($this->airportsService);

        $this->pdo->method('prepare')->willReturn($this->createMock(\PDOStatement::class));
        $this->pdo->method('query')->willReturn($this->createMock(\PDOStatement::class));
        $this->pdo->method('exec')->willReturn(1);
    }

    public function testGetAirports(): void
    {
        $this->airportsRepository->method('getAllAirports')->willReturn([
            ['id' => 1, 'name' => 'Airport 1'],
            ['id' => 2, 'name' => 'Airport 2'],
        ]);

        $response = $this->airportsController->getAirports();

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals(['airports' => [
            ['id' => 1, 'name' => 'Airport 1'],
            ['id' => 2, 'name' => 'Airport 2'],
        ]], json_decode($response->getContent(), true));
    }

    public function testCreateAirport(): void
    {
        $this->airportsService->method('createAirport')->willReturn(1);

        $response = $this->airportsController->createAirport(['name' => 'Airport 1']);

        $this->assertEquals(201, $response->getStatusCode());
        $this->assertEquals(['message' => 'Airport created successfully'], json_decode($response->getContent(), true));
    }

    public function testUpdateAirport(): void
    {
        $this->airportsService->method('updateAirport')->willReturn(1);

        $response = $this->airportsController->updateAirport(1, ['name' => 'Airport 1']);

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals(['message' => 'Airport updated successfully'], json_decode($response->getContent(), true));
    }

    public function testDeleteAirport(): void
    {
        $this->airportsService->method('deleteAirport')->willReturn(1);

        $response = $this->airportsController->deleteAirport(1);

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals(['message' => 'Airport deleted successfully'], json_decode($response->getContent(), true));
    }
}



// AirportsController.php
namespace App\Controller;

use App\Service\AirportsService;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;

class AirportsController
{
    private $airportsService;

    public function __construct(AirportsService $airportsService)
    {
        $this->airportsService = $airportsService;
    }

    public function getAirports(): JsonResponse
    {
        $airports = $this->airportsService->getAllAirports();
        return new JsonResponse(['airports' => $airports]);
    }

    public function createAirport(Request $request): JsonResponse
    {
        $airport = $request->request->all();
        $this->airportsService->createAirport($airport);
        return new JsonResponse(['message' => 'Airport created successfully']);
    }

    public function updateAirport(int $id, Request $request): JsonResponse
    {
        $airport = $request->request->all();
        $this->airportsService->updateAirport($id, $airport);
        return new JsonResponse(['message' => 'Airport updated successfully']);
    }

    public function deleteAirport(int $id): JsonResponse
    {
        $this->airportsService->deleteAirport($id);
        return new JsonResponse(['message' => 'Airport deleted successfully']);
    }
}



// AirportsService.php
namespace App\Service;

use App\Repository\AirportsRepository;

class AirportsService
{
    private $airportsRepository;

    public function __construct(AirportsRepository $airportsRepository)
    {
        $this->airportsRepository = $airportsRepository;
    }

    public function getAllAirports(): array
    {
        return $this->airportsRepository->getAllAirports();
    }

    public function createAirport(array $airport): int
    {
        // Create airport logic
        return 1;
    }

    public function updateAirport(int $id, array $airport): int
    {
        // Update airport logic
        return 1;
    }

    public function deleteAirport(int $id): int
    {
        // Delete airport logic
        return 1;
    }
}



// AirportsRepository.php
namespace App\Repository;

class AirportsRepository
{
    public function getAllAirports(): array
    {
        // Get all airports logic
        return [
            ['id' => 1, 'name' => 'Airport 1'],
            ['id' => 2, 'name' => 'Airport 2'],
        ];
    }
}