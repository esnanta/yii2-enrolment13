<?php

namespace console\components;

use DomainException;
use yii\db\Connection;

/** Match the selected database and server across Yii and the native mysql client. */
final class ProjectDatabaseIdentity
{
    public static function sql(Connection $db): string
    {
        // Discover optional native identifiers without assuming a server vendor or version.
        $variables = $db->createCommand(
            "SHOW GLOBAL VARIABLES WHERE Variable_name IN ('server_uuid', 'server_uid')"
        )->queryColumn();
        $variables = array_map('strtolower', $variables);
        $fields = [
            'DATABASE()', '@@GLOBAL.hostname', '@@GLOBAL.port',
            '@@GLOBAL.server_id', '@@GLOBAL.datadir',
        ];
        if (in_array('server_uuid', $variables, true)) {
            $fields[] = '@@GLOBAL.server_uuid';
        } elseif (in_array('server_uid', $variables, true)) {
            $fields[] = '@@GLOBAL.server_uid';
        }

        // Hex encoding separates values unambiguously without exposing server metadata.
        $fields = array_map(static fn (string $field): string => "HEX(CAST($field AS CHAR))", $fields);
        return "SELECT SHA2(CONCAT(" . implode(", ':', ", $fields) . "), 256)";
    }

    public static function read(Connection $db): string
    {
        $identity = $db->createCommand(self::sql($db))->queryScalar();
        if (!is_string($identity) || !preg_match('/^[a-f0-9]{64}$/D', $identity)) {
            throw new DomainException('Cannot verify the database server identity.');
        }

        return $identity;
    }
}
