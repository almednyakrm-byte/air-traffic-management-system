<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\AircraftController;
use App\Repository\AircraftRepository;
use App\Service\AircraftService;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;

class TestAircraft extends TestCase
{
    private $aircraftController;
    private $aircraftRepository;
    private $aircraftService;
    private $router;

    protected function setUp(): void
    {
        $this->aircraftRepository = $this->createMock(AircraftRepository::class);
        $this->aircraftService = $this->createMock(AircraftService::class);
        $this->router = $this->createMock(RouterInterface::class);

        $this->aircraftController = new AircraftController(
            $this->aircraftRepository,
            $this->aircraftService,
            $this->router
        );
    }

    public function testGetAircrafts(): void
    {
        $this->aircraftRepository->expects($this->once())
            ->method('findAll')
            ->willReturn([
                ['id' => 1, 'name' => 'Airbus A320'],
                ['id' => 2, 'name' => 'Boeing 737'],
            ]);

        $response = $this->aircraftController->getAircrafts();

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testCreateAircraft(): void
    {
        $request = new Request([], [], ['name' => 'Airbus A350']);
        $this->aircraftService->expects($this->once())
            ->method('createAircraft')
            ->with(['name' => 'Airbus A350'])
            ->willReturn(['id' => 3, 'name' => 'Airbus A350']);

        $response = $this->aircraftController->createAircraft($request);

        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testUpdateAircraft(): void
    {
        $request = new Request([], [], ['id' => 1, 'name' => 'Airbus A320-200']);
        $this->aircraftRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(['id' => 1, 'name' => 'Airbus A320']);
        $this->aircraftService->expects($this->once())
            ->method('updateAircraft')
            ->with(['id' => 1, 'name' => 'Airbus A320-200'])
            ->willReturn(['id' => 1, 'name' => 'Airbus A320-200']);

        $response = $this->aircraftController->updateAircraft($request);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testDeleteAircraft(): void
    {
        $this->aircraftRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(['id' => 1, 'name' => 'Airbus A320']);

        $response = $this->aircraftController->deleteAircraft(1);

        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}


This test file covers the CRUD operations for the 'aircraft' module. It uses mocked PDO statements to simulate database interactions. The tests verify that the correct HTTP status codes and response headers are returned for each operation.