<?php
use PHPUnit\Framework\TestCase;

require_once 'app/Models/ColisModel.php';

class ColisModelTest extends TestCase
{
    public function testGetStatsByClient()
    {
        $mysqli = $this->createMock(mysqli::class);
        $stmt = $this->createMock(mysqli_stmt::class);
        $result = $this->createMock(mysqli_result::class);
        $clientId = 1;

        $mysqli->expects($this->exactly(3))
            ->method('prepare')
            ->willReturnMap([
                ["SELECT COUNT(*) as c FROM colis WHERE statut = 'En attente' AND cree_par = ?", $stmt],
                ["SELECT COUNT(*) as c FROM colis WHERE statut = 'Livré' AND cree_par = ?", $stmt],
                ["SELECT COUNT(*) as c FROM colis WHERE statut = 'Retourné' AND cree_par = ?", $stmt],
            ]);

        $stmt->expects($this->exactly(3))->method('bind_param')->with('i', $clientId);
        $stmt->expects($this->exactly(3))->method('execute');
        $stmt->expects($this->exactly(3))->method('get_result')->willReturn($result);
        $result->expects($this->exactly(3))
            ->method('fetch_assoc')
            ->willReturnOnConsecutiveCalls(['c' => 10], ['c' => 20], ['c' => 5]);

        $stats = ColisModel::getStatsByClient($mysqli, $clientId);

        $this->assertEquals(['attente' => 10, 'livre' => 20, 'retourne' => 5], $stats);
    }

    public function testGetByClient()
    {
        $mysqli = $this->createMock(mysqli::class);
        $stmt = $this->createMock(mysqli_stmt::class);
        $result = $this->createMock(mysqli_result::class);
        $clientId = 1;
        $colisData = [['id' => 1, 'cree_par' => $clientId]];

        $mysqli->expects($this->once())
            ->method('prepare')
            ->with("SELECT * FROM colis WHERE cree_par=? ORDER BY date_creation DESC")
            ->willReturn($stmt);
        $stmt->expects($this->once())->method('bind_param')->with('i', $clientId);
        $stmt->expects($this->once())->method('execute');
        $stmt->expects($this->once())->method('get_result')->willReturn($result);
        $result->expects($this->exactly(2))->method('fetch_assoc')->willReturnOnConsecutiveCalls($colisData[0], null);

        $colis = ColisModel::getByClient($mysqli, $clientId);

        $this->assertEquals($colisData, $colis);
    }

    public function testGetById()
    {
        $mysqli = $this->createMock(mysqli::class);
        $stmt = $this->createMock(mysqli_stmt::class);
        $result = $this->createMock(mysqli_result::class);
        $colisId = 1;
        $colisData = ['id' => $colisId];

        $mysqli->expects($this->once())->method('prepare')->with("SELECT * FROM colis WHERE id=?")->willReturn($stmt);
        $stmt->expects($this->once())->method('bind_param')->with('i', $colisId);
        $stmt->expects($this->once())->method('execute');
        $stmt->expects($this->once())->method('get_result')->willReturn($result);
        $result->expects($this->once())->method('fetch_assoc')->willReturn($colisData);

        $colis = ColisModel::getById($mysqli, $colisId);

        $this->assertEquals($colisData, $colis);
    }

    public function testCreate()
    {
        // Mock stdClass which allows dynamic properties like insert_id
        $mysqli = $this->getMockBuilder(stdClass::class)
                       ->addMethods(['prepare'])
                       ->getMock();
        $mysqli->insert_id = 1;

        $stmt = $this->createMock(mysqli_stmt::class);

        $mysqli->expects($this->once())->method('prepare')->willReturn($stmt);
        $stmt->expects($this->once())->method('bind_param');
        $stmt->expects($this->once())->method('execute')->willReturn(true);

        $insertId = ColisModel::create($mysqli, 1, '12345', 'Testville');

        $this->assertEquals(1, $insertId);
    }

    public function testValider()
    {
        $mysqli = $this->createMock(mysqli::class);
        $stmtGet = $this->createMock(mysqli_stmt::class);
        $stmtUpdate = $this->createMock(mysqli_stmt::class);
        $result = $this->createMock(mysqli_result::class);
        $colisId = 1;
        $colisData = ['id' => $colisId, 'statut' => 'Brouillon', 'historique' => ''];

        // Mock the sequence of prepare calls
        $mysqli->expects($this->exactly(2))
               ->method('prepare')
               ->withConsecutive(
                   ["SELECT * FROM colis WHERE id=?"],
                   [$this->stringContains("UPDATE colis SET statut='En attente'")]
               )
               ->willReturnOnConsecutiveCalls($stmtGet, $stmtUpdate);

        // Expectations for the SELECT statement from getById
        $stmtGet->expects($this->once())->method('bind_param')->with('i', $colisId);
        $stmtGet->expects($this->once())->method('execute');
        $stmtGet->expects($this->once())->method('get_result')->willReturn($result);
        $result->expects($this->once())->method('fetch_assoc')->willReturn($colisData);

        // Expectations for the UPDATE statement
        $stmtUpdate->expects($this->once())->method('bind_param');
        $stmtUpdate->expects($this->once())->method('execute')->willReturn(true);

        $updateResult = ColisModel::valider($mysqli, $colisId);

        $this->assertTrue($updateResult);
    }

    public function testSommeColis()
    {
        $mysqli = $this->createMock(mysqli::class);
        $result = $this->createMock(mysqli_result::class);

        $ids = [1, 2, 3];
        $expectedSum = 150;

        $mysqli->expects($this->once())
            ->method('query')
            ->with("SELECT SUM(montant) as total FROM colis WHERE id IN (1,2,3)")
            ->willReturn($result);

        $result->expects($this->once())
            ->method('fetch_assoc')
            ->willReturn(['total' => $expectedSum]);

        $sum = ColisModel::sommeColis($mysqli, $ids);

        $this->assertEquals($expectedSum, $sum);
    }
}
