<?php

namespace Nicotec\EmailingBundle\Csv;

use Doctrine\ORM\EntityManagerInterface;
use Nicotec\EmailingBundle\Entity\Recipient;
use SplFileObject;
use Symfony\Component\Mercure\HubInterface;
use Symfony\Component\Mercure\Update;
use Throwable;

/**
 * @todo
 */
final class CsvImporter
{
    public function __construct(private EntityManagerInterface $em, private HubInterface $hub)
    {
    }

    public function importCsv(string $content, string $importId, bool $sendNotification)
    {
        $sqlConnection = $this->em->getConnection();

        try {
            $sqlConnection->beginTransaction();

            $sqlConnection->exec('TRUNCATE first_name_stat');

            $this->doHandle($content, $importId, $sendNotification);

            $sqlConnection->commit();
        } catch (Throwable $e) {
            $sqlConnection->rollback();

            throw $e;
        }
    }

    private function doHandle(string $content, string $importId, bool $sendNotification)
    {
        $tmpFile = tempnam(sys_get_temp_dir(), "async-csv-$importId-");
        file_put_contents($tmpFile, $content);

        $csv = new SplFileObject($tmpFile);
        $csv->setFlags(SplFileObject::READ_CSV | SplFileObject::SKIP_EMPTY | SplFileObject::DROP_NEW_LINE);
        $csv->setCsvControl(';');

        $batchSize = 100;
        $lineCount = $this->countLines($tmpFile);

        if ($sendNotification) {
            $this->publishProgress($importId, 'message', sprintf('Import of CSV with %d lines started.', $lineCount));
        }

        foreach ($csv as $lineNumber => $data) {
            if (0 === $lineNumber || !$data) {
                continue;
            }

            [$gender, $firstName, $yearOfBirth, $count] = $data;

            if ('XXXX' === $yearOfBirth) {
                $yearOfBirth = null;
            }

            $firstNameStat = (new Recipient());

            $this->em->persist($firstNameStat);

            if (0 === $lineNumber % $batchSize) {
                $this->em->flush();
                $this->em->clear();

                if ($sendNotification) {
                    $this->publishProgress($importId, 'progress', [
                        'current' => $lineNumber,
                        'total' => $lineCount,
                    ]);
                }
            }
        }

        $this->em->flush();
        $this->em->clear();

        if ($sendNotification) {
            $this->publishProgress($importId, 'progress', [
                'current' => $lineNumber,
                'total' => $lineCount,
            ]);

            $this->publishProgress($importId, 'message', sprintf('Import of CSV with %d lines finished.', $lineCount));
        }
    }

    private function publishProgress(string $importId, string $type, $data = null)
    {
        $update = new Update(
            "csv:$importId",
            json_encode(['type' => $type, 'data' => $data]),
        );

        ($this->hub)($update);
    }

    private function countLines(string $filePath): int
    {
        $count = 0;
        $handle = fopen($filePath, 'r');
        while (!feof($handle)) {
            fgets($handle);
            ++$count;
        }
        fclose($handle);

        return $count;
    }
}
