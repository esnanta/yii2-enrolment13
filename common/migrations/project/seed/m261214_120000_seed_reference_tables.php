<?php

use common\migrations\project\ReferenceSchema;
use yii\db\Migration;
use yii\db\Query;

require_once __DIR__ . '/../ReferenceSchema.php';

/** Optional initial reference data; never replaces existing records. */
class m261214_120000_seed_reference_tables extends Migration
{
    public const TITLES = [
        'religion' => [
            'Islam',
            'Kristen Protestan',
            'Kristen Katolik',
            'Hindu',
            'Buddha',
            'Khonghucu',
            'Lainnya',
        ],
        'residence' => [
            'Bersama Orang Tua',
            'Bersama Wali',
            'Kos',
            'Asrama',
            'Panti Asuhan',
            'Lainnya',
        ],
        'transportation' => [
            'Jalan Kaki',
            'Kendaraan Pribadi',
            'Kendaraan Umum',
            'Jemputan Sekolah',
            'Kereta Api',
            'Ojek',
            'Andong',
            'Perahu',
            'Lainnya',
        ],
        'occupation' => [
            'Tidak Bekerja',
            'Nelayan',
            'Petani',
            'Peternak',
            'PNS/TNI/Polri',
            'Karyawan Swasta',
            'Pedagang Kecil',
            'Pedagang Besar',
            'Wiraswasta',
            'Wirausaha',
            'Buruh',
            'Pensiunan',
            'Meninggal Dunia',
            'Lain-lain',
        ],
        'income' => [
            'Kurang dari Rp. 500.000',
            'Rp. 500.000 - Rp. 999.999',
            'Rp. 1.000.000 - Rp. 1.999.999',
            'Rp. 2.000.000 - Rp. 4.999.999',
            'Rp. 5.000.000 - Rp. 20.000.000',
            'Lebih dari Rp. 20.000.000',
        ],
        'educational_stage' => [
            'Tidak Sekolah',
            'Putus SD',
            'SD Sederajat',
            'SMP Sederajat',
            'SMA Sederajat',
            'D1',
            'D2',
            'D3',
            'D4',
            'S1',
            'S2',
            'S3',
        ],
        'semester' => [
            'Semester III',
            'Semester IV',
            'Semester V',
        ],
        'course' => [
            'Pendidikan Agama',
            'Bahasa Indonesia',
            'Bahasa Inggris',
            'Matematika',
            'IPA',
        ],
    ];

    public const COUNTS = [
        'religion' => 7,
        'residence' => 6,
        'transportation' => 9,
        'occupation' => 14,
        'income' => 6,
        'educational_stage' => 12,
        'semester' => 3,
        'course' => 5,
    ];

    private array $results = [];

    /** Build the approved business columns without IDs or legacy metadata. */
    public static function dataset(): array
    {
        $dataset = [];
        foreach (self::TITLES as $name => $titles) {
            foreach ($titles as $index => $title) {
                $row = [
                    'title' => $title,
                    'description' => $name === 'course' && $title === 'IPA'
                        ? 'Mapel SMP, untuk penerimaan siswa di SMA' : null,
                ];
                if (isset(ReferenceSchema::BUSINESS[$name]['sequence'])) {
                    $row['sequence'] = $index + 1;
                }
                $dataset[$name][] = $row;
            }
        }

        return $dataset;
    }

    /** Validate the complete dataset before any writes. */
    public static function validateDataset(array $dataset): void
    {
        if (array_keys($dataset) !== array_keys(self::COUNTS)) {
            throw new RuntimeException('Unexpected seed table inventory.');
        }
        foreach ($dataset as $name => $rows) {
            if (!array_is_list($rows) || count($rows) !== self::COUNTS[$name]) {
                throw new RuntimeException('Unexpected seed row count: ' . $name);
            }
            $sequenced = isset(ReferenceSchema::BUSINESS[$name]['sequence']);
            $expected = $sequenced ? ['title', 'description', 'sequence'] : ['title', 'description'];
            foreach ($rows as $index => $row) {
                if (!is_array($row) || array_keys($row) !== $expected
                    || !is_string($row['title']) || trim($row['title']) === ''
                    || !mb_check_encoding($row['title'], 'UTF-8')
                    || mb_strlen($row['title'], 'UTF-8') > 100
                    || ($row['description'] !== null && (!is_string($row['description'])
                        || !mb_check_encoding($row['description'], 'UTF-8')
                        || strlen($row['description']) > 255))
                    || ($sequenced && $row['sequence'] !== $index + 1)) {
                    throw new RuntimeException('Invalid seed row: ' . $name);
                }
            }
        }
    }

    /** Use the actual database collation rather than PHP case folding. */
    protected function assertUniqueTitles(string $name, array $rows): void
    {
        $selects = [];
        $params = [];
        foreach ($rows as $index => $row) {
            $key = ':title' . $index;
            $selects[] = 'SELECT CONVERT(' . $key . ' USING utf8mb4) COLLATE utf8mb4_unicode_ci AS title';
            $params[$key] = $row['title'];
        }
        $unique = $this->db->createCommand(
            'SELECT COUNT(DISTINCT title) FROM (' . implode(' UNION ALL ', $selects) . ') AS seed_titles',
            $params
        )->queryScalar();
        if ((int) $unique !== count($rows)) {
            throw new RuntimeException('Duplicate seed titles: ' . $name);
        }
    }

    protected function assertSchema(string $name): void
    {
        $contract = new ReferenceSchema(['db' => $this->db]);
        $contract->assertTarget($name);
        $raw = $this->db->schema->getRawTableName(ReferenceSchema::table($name));
        $engine = $this->db->createCommand(
            'SELECT ENGINE FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=:name',
            [':name' => $raw]
        )->queryScalar();
        if ($engine !== 'InnoDB') {
            throw new RuntimeException('Nontransactional seed target: ' . $name);
        }
        $triggers = $this->db->createCommand(
            'SELECT COUNT(*) FROM information_schema.TRIGGERS WHERE EVENT_OBJECT_SCHEMA=DATABASE() AND EVENT_OBJECT_TABLE=:name',
            [':name' => $raw]
        )->queryScalar();
        if ((int) $triggers !== 0) {
            throw new RuntimeException('Unexpected seed target triggers: ' . $name);
        }
    }

    protected function physicalCount(string $name): int
    {
        return (int) (new Query())->from(ReferenceSchema::table($name))->count('*', $this->db);
    }

    protected function newUuid(): string
    {
        $uuid = (string) $this->db->createCommand('SELECT UUID()')->queryScalar();
        if (preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/iD', $uuid) !== 1) {
            throw new RuntimeException('Invalid generated seed UUID.');
        }

        return $uuid;
    }

    public function safeUp()
    {
        $this->results = [];
        $dataset = self::dataset();
        self::validateDataset($dataset);

        foreach ($dataset as $name => $rows) {
            $this->assertSchema($name);
            $this->assertUniqueTitles($name, $rows);
        }

        // Operators must stop concurrent writers for the entire migration.
        $timestamp = gmdate('Y-m-d H:i:s');
        $seen = [];
        foreach ($dataset as $name => $rows) {
            if ($this->physicalCount($name) !== 0) {
                $this->results[$name] = [0, count($rows)];
                continue;
            }
            $values = [];
            foreach ($rows as $row) {
                $uuid = $this->newUuid();
                $key = strtolower($uuid);
                if (isset($seen[$key])) {
                    throw new RuntimeException('Duplicate generated seed UUID.');
                }
                $seen[$key] = true;
                $values[] = $row + [
                    'uuid' => $uuid,
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                    'created_by' => null,
                    'updated_by' => null,
                    'deleted_at' => null,
                    'deleted_by' => null,
                    'verlock' => 0,
                    'is_deleted' => 0,
                ];
            }
            $this->batchInsert(
                ReferenceSchema::table($name),
                array_keys($values[0]),
                array_map('array_values', $values)
            );
            if ($this->physicalCount($name) !== count($rows)) {
                throw new RuntimeException('Seed row count mismatch: ' . $name);
            }
            $this->results[$name] = [count($rows), 0];
        }

        return true;
    }

    public function up()
    {
        if ($this->db->getTransaction() !== null) {
            throw new RuntimeException('Run seed migration without an outer transaction.');
        }
        if (parent::up() === false) {
            return false;
        }
        // Yii commits safeUp before returning; history is recorded separately.
        foreach ($this->results as $name => [$inserted, $skipped]) {
            echo "SEED $name inserted=$inserted skipped=$skipped\n";
        }

        return true;
    }

    public function safeDown()
    {
        echo "Optional reference seed rollback is disabled to protect existing references.\n";

        return false;
    }
}
