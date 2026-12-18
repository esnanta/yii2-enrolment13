<?php

namespace backend\components;

use backend\models\ApplicantReport;
use DomainException;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use RuntimeException;
use Throwable;
use yii\db\ActiveQuery;

final class ApplicantReportWorkbook
{
    /** @return resource */
    public function stream(ApplicantReport $report, ActiveQuery $query)
    {
        $dimensions = $report->dimensions((int) (clone $query)->count());
        if (!$dimensions['allowed']) {
            throw new DomainException('No applicants found or export limit exceeded.');
        }

        $workbook = new Spreadsheet();
        $stream = null;
        try {
            $sheet = $workbook->getActiveSheet();
            $sheet->setTitle('Applicants');
            $this->writeRow($sheet, 1, ApplicantReport::headers());
            $count = 0;
            foreach ($report->rows($query, $dimensions['maxRecords'] + 1) as $values) {
                if (++$count > $dimensions['maxRecords']) {
                    throw new DomainException('The applicant export limit was exceeded.');
                }
                $this->writeRow($sheet, $count + 1, $values);
            }
            if ($count === 0) {
                throw new DomainException('No applicants found.');
            }

            $lastColumn = Coordinate::stringFromColumnIndex($dimensions['columns']);
            $sheet->getStyle('A1:' . $lastColumn . '1')->getFont()->setBold(true);
            $sheet->freezePane('A2');
            $sheet->setAutoFilter('A1:' . $lastColumn . ($count + 1));

            $stream = fopen('php://temp', 'w+b');
            if ($stream === false) {
                throw new RuntimeException('Could not open the report stream.');
            }
            (new Xlsx($workbook))->save($stream);
            rewind($stream);
            return $stream;
        } catch (Throwable $exception) {
            if (is_resource($stream)) {
                fclose($stream);
            }
            throw $exception;
        } finally {
            $workbook->disconnectWorksheets();
        }
    }

    private function writeRow(Worksheet $sheet, int $row, array $values): void
    {
        foreach ($values as $index => $value) {
            if ($value !== null) {
                $type = is_int($value) || is_float($value) ? DataType::TYPE_NUMERIC : DataType::TYPE_STRING;
                $sheet->setCellValueExplicit([$index + 1, $row], $value, $type);
            }
        }
    }
}
