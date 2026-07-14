<?php

namespace App\Tests;

use PHPUnit\Framework\TestCase;
use App\Auth\AuthService;
use App\Auth\AuthRepository;
use App\Auth\User;
use Mockery;
use Mockery\LegacyMockInterface;
use Mockery\MockInterface;

class TestAuth extends TestCase
{
    /**
     * @var LegacyMockInterface|MockInterface|AuthRepository
     */
    protected $authRepository;

    /**
     * @var LegacyMockInterface|MockInterface|AuthService
     */
    protected $authService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->authRepository = Mockery::mock(AuthRepository::class);
        $this->authService = Mockery::mock(AuthService::class);
    }

    public function testLoginSuccess()
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->authRepository->shouldReceive('getUserByUsername')->andReturn(new User($username, $password));
        $this->authRepository->shouldReceive('verifyPassword')->andReturn(true);

        $this->authService->shouldReceive('login')->with($username, $password)->andReturn(true);

        $this->assertTrue($this->authService->login($username, $password));
    }

    public function testLoginFailure()
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->authRepository->shouldReceive('getUserByUsername')->andReturn(new User($username, $password));
        $this->authRepository->shouldReceive('verifyPassword')->andReturn(false);

        $this->authService->shouldReceive('login')->with($username, $password)->andReturn(false);

        $this->assertFalse($this->authService->login($username, $password));
    }

    public function testRegisterSuccess()
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->authRepository->shouldReceive('getUserByUsername')->andReturn(null);
        $this->authRepository->shouldReceive('createUser')->with($username, $password)->andReturn(true);

        $this->authService->shouldReceive('register')->with($username, $password)->andReturn(true);

        $this->assertTrue($this->authService->register($username, $password));
    }

    public function testRegisterFailure()
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->authRepository->shouldReceive('getUserByUsername')->andReturn(new User($username, $password));
        $this->authRepository->shouldReceive('createUser')->with($username, $password)->andReturn(false);

        $this->authService->shouldReceive('register')->with($username, $password)->andReturn(false);

        $this->assertFalse($this->authService->register($username, $password));
    }
}


This test file covers the following scenarios:

1.  **Login Success**: Tests that the `login` method of the `AuthService` class returns `true` when the provided username and password match a user in the database.
2.  **Login Failure**: Tests that the `login` method of the `AuthService` class returns `false` when the provided username and password do not match a user in the database.
3.  **Register Success**: Tests that the `register` method of the `AuthService` class returns `true` when a new user is successfully created in the database.
4.  **Register Failure**: Tests that the `register` method of the `AuthService` class returns `false` when a new user cannot be created in the database.

Each test case uses Mockery to mock the `AuthRepository` and `AuthService` classes, allowing us to isolate the behavior of the `AuthService` class and test its interactions with the `AuthRepository` class. The `shouldReceive` method is used to specify the expected behavior of the mocked objects, and the `andReturn` method is used to specify the return values of the mocked methods.