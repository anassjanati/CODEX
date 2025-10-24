<?php
use PHPUnit\Framework\TestCase;

require_once 'app/Models/BonLivraisonModel.php';

class BonLivraisonModelTest extends TestCase
{
    public function testGetAll()
    {
        $mysqli = $this->createMock(mysqli::class);
        $stmt = $this->createMock(mysqli_stmt::class);
        $result = $this->createMock(mysqli_result::class);
        $clientId = 1;
        $bonData = [['id' => 1, 'client_id' => $clientId]];

        $mysqli->expects($this->once())
            ->method('prepare')
            ->with("SELECT * FROM bons_livraison WHERE archived=0 AND client_id=? ORDER BY date_gen DESC")
            ->willReturn($stmt);

        $stmt->expects($this->once())
            ->method('bind_param')
            ->with('i', $clientId);

        $stmt->expects($this->once())
            ->method('execute');

        $stmt->expects($this->once())
            ->method('get_result')
            ->willReturn($result);

        $result->expects($this->exactly(2))
            ->method('fetch_assoc')
            ->willReturnOnConsecutiveCalls($bonData[0], null);

        $bons = BonLivraisonModel::getAll($mysqli, $clientId);

        $this->assertEquals($bonData, $bons);
    }

    public function testGetById()
    {
        $mysqli = $this->createMock(mysqli::class);
        $stmt = $this->createMock(mysqli_stmt::class);
        $result = $this->createMock(mysqli_result::class);
        $bonId = 1;
        $bonData = ['id' => $bonId];

        $mysqli->expects($this->once())
            ->method('prepare')
            ->with("SELECT * FROM bons_livraison WHERE id=?")
            ->willReturn($stmt);

        $stmt->expects($this->once())
            ->method('bind_param')
            ->with('i', $bonId);

        $stmt->expects($this->once())
            ->method('execute');

        $stmt->expects($this->once())
            ->method('get_result')
            ->willReturn($result);

        $result->expects($this->once())
            ->method('fetch_assoc')
            ->willReturn($bonData);

        $bon = BonLivraisonModel::getById($mysqli, $bonId);

        $this->assertEquals($bonData, $bon);
    }

    public function testCreate()
    {
        $mysqli = $this->getMockBuilder(stdClass::class)
                       ->addMethods(['prepare'])
                       ->getMock();
        $mysqli->insert_id = 1;

        $stmt = $this->createMock(mysqli_stmt::class);

        $mysqli->expects($this->exactly(2)) // Once for the bon, once for the colis
               ->method('prepare')
               ->willReturn($stmt);

        $stmt->expects($this->exactly(2))
             ->method('bind_param');

        $stmt->expects($this->exactly(2))
             ->method('execute')
             ->willReturn(true);

        $data = ['client_id' => 1];
        $colis_ids = [1];
        $bonId = BonLivraisonModel::create($mysqli, $data, $colis_ids);

        $this->assertEquals(1, $bonId);
    }
}
