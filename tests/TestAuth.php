<?php

namespace App\Tests;

use PHPUnit\Framework\TestCase;
use App\Auth\Auth;
use App\Auth\User;
use App\Auth\Repository\UserRepository;
use App\Auth\Repository\UserRepositoryInterface;
use Mockery;
use Mockery\LegacyMockInterface;
use Mockery\MockInterface;

class TestAuth extends TestCase
{
    /**
     * @var LegacyMockInterface|UserRepositoryInterface
     */
    protected $userRepository;

    protected function setUp(): void
    {
        $this->userRepository = Mockery::mock(UserRepositoryInterface::class);
        $this->userRepository->shouldReceive('getUserByUsername')->andReturn(new User());
        $this->userRepository->shouldReceive('saveUser')->andReturn(true);
    }

    public function testLogin()
    {
        $auth = new Auth($this->userRepository);
        $username = 'testuser';
        $password = 'testpassword';

        $this->userRepository->shouldReceive('getUserByUsername')->with($username)->andReturn(new User());

        $result = $auth->login($username, $password);
        $this->assertTrue($result);
    }

    public function testRegister()
    {
        $auth = new Auth($this->userRepository);
        $username = 'testuser';
        $password = 'testpassword';

        $this->userRepository->shouldReceive('getUserByUsername')->with($username)->andReturn(null);
        $this->userRepository->shouldReceive('saveUser')->with(new User($username, $password))->andReturn(true);

        $result = $auth->register($username, $password);
        $this->assertTrue($result);
    }

    public function tearDown(): void
    {
        Mockery::close();
    }
}


This test file covers two main scenarios: login and registration. It uses Mockery to mock the UserRepositoryInterface, which is used by the Auth class. The testLogin method tests that the login method of the Auth class returns true when the user exists in the database. The testRegister method tests that the register method of the Auth class returns true when the user is successfully created in the database.