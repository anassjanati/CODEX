<?php
use PHPUnit\Framework\TestCase;

require_once 'app/Models/ClientModel.php';

class ClientModelTest extends TestCase
{
    public function testFindByEmail()
    {
        $mysqli = $this->createMock(mysqli::class);
        $stmt = $this->createMock(mysqli_stmt::class);
        $result = $this->createMock(mysqli_result::class);

        $email = 'client@example.com';
        $clientData = ['id' => 1, 'email' => $email];

        $mysqli->expects($this->once())
            ->method('prepare')
            ->with("SELECT * FROM clients WHERE email = ?")
            ->willReturn($stmt);

        $stmt->expects($this->once())
            ->method('bind_param')
            ->with('s', $email);

        $stmt->expects($this->once())
            ->method('execute');

        $stmt->expects($this->once())
            ->method('get_result')
            ->willReturn($result);

        $result->expects($this->once())
            ->method('fetch_assoc')
            ->willReturn($clientData);

        $client = ClientModel::findByEmail($mysqli, $email);

        $this->assertEquals($clientData, $client);
    }
}
