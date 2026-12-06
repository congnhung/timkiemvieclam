<?php

namespace App\Models\Concerns;

trait UnescapedJson
{
    /**
     * Giữ nguyên tiếng Việt có dấu khi lưu các cột JSON/array xuống MySQL để đọc trực tiếp trong phpMyAdmin.
     */
    protected function asJson($value)
    {
        return json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
}
