<?php

use yii\db\Migration;
use yii\db\Query;

/**
 * Required legacy-upgrade seed equivalents, excluding demo accounts and ads.
 */
class m261213_130000_reconcile_starter_kit_seed extends Migration
{
    public function safeUp()
    {
        $now = time();
        $this->ensure('article_category', ['slug'=>'news'], ['title'=>'News','status'=>1,'created_at'=>$now]);
        $this->ensure('widget_menu', ['key'=>'frontend-index'], ['title'=>'Frontend index menu','items'=>'[]','status'=>1]);
        $this->ensure('widget_text', ['key'=>'backend_welcome'], [
            'title'=>'Welcome to backend','body'=>'<p>Welcome to the dashboard</p>','status'=>1,'created_at'=>$now,'updated_at'=>$now,
        ]);
        $this->ensure('widget_carousel', ['key'=>'index'], ['status'=>0]);
        foreach (self::settings() as $key=>$value) {
            $this->ensure('key_storage_item', ['key'=>$key], ['value'=>$value]);
        }
        // No invented about page, carousel demo image, advertisements or users.
        // Existing pages remain draft until the owner identifies the about page.
        return true;
    }

    public static function settings(): array
    {
        return [
            'backend.theme-skin'=>'skin-blue',
            'backend.layout-fixed'=>'0',
            'backend.layout-boxed'=>'0',
            'backend.layout-collapsed-sidebar'=>'0',
            'frontend.maintenance'=>'disabled',
        ];
    }

    private function ensure(string $name, array $key, array $defaults): void
    {
        $table = '{{%'.$name.'}}';
        $query = (new Query())->from($table)->where($key);
        $count = (int)$query->count('*',$this->db);
        if ($count > 1) {
            throw new RuntimeException('Ambiguous seed key: '.$name);
        }
        if ($count === 0) {
            $this->db->createCommand()->insert($table,$key+$defaults)->execute();
        }
        if ((int)$query->count('*',$this->db) !== 1) {
            throw new RuntimeException('Seed verification failed: '.$name);
        }
    }

    public function safeDown()
    {
        echo "Automatic rollback of legacy seed reconciliation is unsupported.\n";
        return false;
    }
}
