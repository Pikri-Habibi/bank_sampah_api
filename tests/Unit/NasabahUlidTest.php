<?php

namespace Tests\Unit;

use App\Models\DetailSetoran;
use App\Models\Nasabah;
use App\Models\Notifikasi;
use App\Models\Penarikan;
use App\Models\Setoran;
use Illuminate\Support\Str;
use PHPUnit\Framework\TestCase;

class NasabahUlidTest extends TestCase
{
    /**
     * @return array<int, array{0: class-string, 1: string}>
     */
    public static function nasabahModelsWithUlidKeys(): array
    {
        return [
            [Nasabah::class, 'id_pengguna_nasabah'],
            [Penarikan::class, 'id_penarikan'],
            [Setoran::class, 'id_setoran'],
            [DetailSetoran::class, 'id_detail'],
            [Notifikasi::class, 'id_notifikasi'],
        ];
    }

    public function test_nasabah_models_generate_ulids_for_their_custom_primary_keys(): void
    {
        foreach (self::nasabahModelsWithUlidKeys() as [$modelClass, $primaryKey]) {
            $model = new $modelClass;

            $this->assertSame($primaryKey, $model->getKeyName());
            $this->assertSame([$primaryKey], $model->uniqueIds());
            $this->assertSame('string', $model->getKeyType());
            $this->assertFalse($model->getIncrementing());
            $this->assertTrue(Str::isUlid($model->newUniqueId()));
        }
    }
}
