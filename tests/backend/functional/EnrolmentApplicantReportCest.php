<?php

namespace tests\backend\functional;

use backend\models\ApplicantReport;
use common\models\Applicant;
use common\models\ApplicantAlmamater;
use common\models\ApplicantFamily;
use common\models\ApplicantGrade;
use common\models\EducationalStage;
use common\models\Event;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
use PHPUnit\Framework\Assert;
use tests\backend\_pages\LoginPage;
use tests\backend\FunctionalTester;
use yii\db\ActiveRecord;
use yii\helpers\Url;

final class EnrolmentApplicantReportCest
{
    public function administratorCanPreviewAndExportTheSameFilteredApplicants(FunctionalTester $I): void
    {
        $active = new Event(['title' => 'Report active event']);
        $other = new Event(['title' => 'Report previous event']);
        $this->save($active, $other);
        Event::updateAll(['is_active' => Event::IS_ACTIVE_ENABLED], ['id' => $active->id]);
        $matched = $this->applicant('=Synthetic approved applicant', 'R0002', $active->id);
        $matched->identity_number = '0000123';
        $this->save($matched);
        $draft = $this->applicant('Synthetic draft applicant', 'R0003', $active->id, false);
        $outside = $this->applicant('Outside record limit', 'R0004', $active->id);
        $previous = $this->applicant('Synthetic older applicant', 'R0002', $other->id);
        $this->applicant('', 'R0005', $active->id);
        $archived = $this->applicant('Archived applicant', 'R0006', $active->id);
        Assert::assertTrue($archived->softDelete());

        $stage = new EducationalStage(['id' => 94, 'title' => 'SD Sederajat']);
        $this->save($stage);
        $this->save(
            new ApplicantAlmamater(['applicant_id' => $matched->id, 'educational_stage_id' => $stage->id, 'title' => 'Report school']),
            new ApplicantFamily(['applicant_id' => $matched->id, 'family_type' => 1, 'title' => 'Report father']),
            new ApplicantGrade(['applicant_id' => $matched->id, 'grade' => 80]),
            new ApplicantGrade(['applicant_id' => $matched->id]),
        );

        LoginPage::openBy($I)->login('webmaster', 'webmaster');
        $I->seeElement('.main-sidebar a[href$="/applicant-report/index"]');
        $I->amOnRoute('/applicant-report/index');
        $I->seeOptionIsSelected('ApplicantReport[event_id]', 'Report active event');
        $I->see($draft->title, 'tbody');
        $I->dontSee($previous->title, 'tbody');
        $I->dontSee($archived->title, 'tbody');
        $I->dontSee('R0005', 'tbody');

        $filters = ['event_id' => $active->id, 'final_status' => Applicant::FINAL_STATUS_YES,
            'approval_status' => Applicant::APPROVAL_STATUS_APPROVE, 'gender_status' => Applicant::GENDER_STATUS_FEMALE,
            'record_from' => 'R0002', 'record_to' => 'R0002'];
        $I->amOnRoute('/applicant-report/index', ['ApplicantReport' => $filters]);
        $I->see($matched->title, 'tbody');
        $I->dontSee($outside->title, 'tbody');
        $I->dontSee($draft->title, 'tbody');
        $I->dontSee($previous->title, 'tbody');

        $report = new ApplicantReport();
        $dimensions = $report->dimensions(1);
        $I->see('1', '[data-dimension="records"]');
        $I->see('2', '[data-dimension="rows"]');
        $I->see((string) $dimensions['columns'], '[data-dimension="columns"]');
        $I->see((string) (2 * $dimensions['columns']), '[data-dimension="cells"]');
        Assert::assertTrue($report->dimensions(700)['allowed']);
        Assert::assertFalse($report->dimensions($dimensions['maxRecords'] + 1)['allowed']);

        $I->submitForm('#applicant-export', []);
        $I->seeResponseCodeIs(200);
        $file = tempnam(sys_get_temp_dir(), 'applicant-report-');
        Assert::assertIsString($file);
        try {
            file_put_contents($file, $I->grabPageSource());
            $workbook = (new Xlsx())->load($file);
            $sheet = $workbook->getActiveSheet();
            $rows = $sheet->toArray(null, false, false);
            Assert::assertCount(2, $rows);
            Assert::assertCount($dimensions['columns'], $rows[0]);
            $record = array_combine($rows[0], $rows[1]);
            Assert::assertSame('R0002', $record['Record Number']);
            Assert::assertSame($matched->title, $record['Name']);
            Assert::assertSame('0000123', $record['Identity Number']);
            Assert::assertSame('Report school', $record['School SD']);
            Assert::assertSame('Report father', $record['Name - Father']);
            Assert::assertSame(40.0, $record['Average Grade']);
            Assert::assertSame('Approved', $record['Approval']);
            $nameColumn = Coordinate::stringFromColumnIndex(array_search('Name', $rows[0], true) + 1);
            $gradeColumn = Coordinate::stringFromColumnIndex(array_search('Average Grade', $rows[0], true) + 1);
            Assert::assertSame(DataType::TYPE_STRING, $sheet->getCell($nameColumn . '2')->getDataType());
            Assert::assertSame(DataType::TYPE_NUMERIC, $sheet->getCell($gradeColumn . '2')->getDataType());
            $workbook->disconnectWorksheets();
        } finally {
            unlink($file);
        }

        $I->amOnRoute('/applicant-report/index', ['ApplicantReport' => ['event_id' => '']]);
        $I->see($previous->title, 'tbody');
        $I->amOnRoute('/applicant-report/download');
        $I->seeResponseCodeIs(405);
        $download = Url::to(['/applicant-report/download']);
        $I->sendAjaxPostRequest($download, ['ApplicantReport' => ['approval_status' => 999]]);
        $I->seeResponseCodeIs(400);
        $I->sendAjaxPostRequest($download, ['ApplicantReport' => ['approval_status' => '1e0']]);
        $I->seeResponseCodeIs(400);
        $I->amOnRoute('/applicant-report/index', ['ApplicantReport' => ['record_from' => 'ZZZZ']]);
        $I->see('0', '[data-dimension="records"]');
        $I->dontSeeElement('#applicant-export');
        $I->sendAjaxPostRequest($download, ['ApplicantReport' => ['record_from' => 'ZZZZ']]);
        $I->seeResponseCodeIs(422);
    }

    public function guestAndManagerCannotReadOrDownloadTheReport(FunctionalTester $I): void
    {
        $I->amOnRoute('/applicant-report/index');
        $I->seeCurrentUrlMatches('~sign-in/login~');
        LoginPage::openBy($I)->login('manager', 'manager');
        $I->dontSeeElement('.main-sidebar a[href$="/applicant-report/index"]');
        $I->amOnRoute('/applicant-report/index');
        $I->seeResponseCodeIs(403);
        $I->sendAjaxPostRequest(Url::to(['/applicant-report/download']), ['ApplicantReport' => ['event_id' => '']]);
        $I->seeResponseCodeIs(403);
    }

    private function applicant(string $title, string $number, int $eventId, bool $finalized = true): Applicant
    {
        $record = new Applicant(['title' => $title, 'record_number' => $number, 'event_id' => $eventId,
            'gender_status' => Applicant::GENDER_STATUS_FEMALE]);
        if ($finalized) {
            $record->final_status = Applicant::FINAL_STATUS_YES;
            $record->approval_status = Applicant::APPROVAL_STATUS_APPROVE;
        }
        $this->save($record);
        return $record;
    }

    private function save(ActiveRecord ...$records): void
    {
        foreach ($records as $record) {
            Assert::assertTrue($record->save(), json_encode($record->getErrors()));
        }
    }
}
