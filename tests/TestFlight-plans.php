<?php

namespace App\Tests\Controller;

use App\Controller\FlightPlansController;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;
use PDOStatement;

class TestFlightPlans extends TestCase
{
    private $controller;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->controller = new FlightPlansController($this->pdo);
    }

    public function testGetAllFlightPlans()
    {
        $expectedResponse = [
            ['id' => 1, 'name' => 'Flight Plan 1'],
            ['id' => 2, 'name' => 'Flight Plan 2'],
        ];

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM flight_plans')
            ->willReturn($this->createMock(PDOStatement::class));

        $stmt = $this->pdo->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $result = $this->pdo->expects($this->once())
            ->method('fetchAll')
            ->willReturn($expectedResponse);

        $response = $this->controller->getAllFlightPlans();
        $this->assertEquals($expectedResponse, $response);
    }

    public function testCreateFlightPlan()
    {
        $data = ['name' => 'New Flight Plan'];
        $expectedResponse = ['id' => 3, 'name' => 'New Flight Plan'];

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO flight_plans (name) VALUES (:name)')
            ->willReturn($this->createMock(PDOStatement::class));

        $stmt = $this->pdo->expects($this->once())
            ->method('execute')
            ->with($data)
            ->willReturn(true);

        $response = $this->controller->createFlightPlan($data);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testUpdateFlightPlan()
    {
        $data = ['id' => 1, 'name' => 'Updated Flight Plan'];
        $expectedResponse = ['id' => 1, 'name' => 'Updated Flight Plan'];

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE flight_plans SET name = :name WHERE id = :id')
            ->willReturn($this->createMock(PDOStatement::class));

        $stmt = $this->pdo->expects($this->once())
            ->method('execute')
            ->with($data)
            ->willReturn(true);

        $response = $this->controller->updateFlightPlan($data);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testDeleteFlightPlan()
    {
        $id = 1;
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM flight_plans WHERE id = :id')
            ->willReturn($this->createMock(PDOStatement::class));

        $stmt = $this->pdo->expects($this->once())
            ->method('execute')
            ->with(['id' => $id])
            ->willReturn(true);

        $response = $this->controller->deleteFlightPlan($id);
        $this->assertTrue($response);
    }
}



// App\Controller\FlightPlansController.php

namespace App\Controller;

use PDO;

class FlightPlansController
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAllFlightPlans()
    {
        $stmt = $this->pdo->prepare('SELECT * FROM flight_plans');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function createFlightPlan(array $data)
    {
        $stmt = $this->pdo->prepare('INSERT INTO flight_plans (name) VALUES (:name)');
        $stmt->execute($data);
        return ['id' => $this->pdo->lastInsertId(), 'name' => $data['name']];
    }

    public function updateFlightPlan(array $data)
    {
        $stmt = $this->pdo->prepare('UPDATE flight_plans SET name = :name WHERE id = :id');
        $stmt->execute($data);
        return ['id' => $data['id'], 'name' => $data['name']];
    }

    public function deleteFlightPlan(int $id)
    {
        $stmt = $this->pdo->prepare('DELETE FROM flight_plans WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return true;
    }
}