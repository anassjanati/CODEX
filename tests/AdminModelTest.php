<?php
use PHPUnit\Framework\TestCase;

require_once 'app/Models/AdminModel.php';

class AdminModelTest extends TestCase
{
    public function testFindByEmail()
    {
        $mysqli = $this->createMock(mysqli::class);
        $stmt = $this->createMock(mysqli_stmt::class);
        $result = $this->createMock(mysqli_result::class);

        $email = 'admin@example.com';
        $adminData = ['id' => 1, 'email' => $email, 'statut' => 1];

        $mysqli->expects($this->once())
            ->method('prepare')
            ->with("SELECT * FROM administrateurs WHERE email=? AND statut=1 LIMIT 1")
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
            ->willReturn($adminData);

        $admin = AdminModel::findByEmail($mysqli, $email);

        $this->assertEquals($adminData, $admin);
    }
}
