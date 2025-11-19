<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Imunisasi extends Model
{
    protected $table = 'imunisasi';
    protected $guarded = [];

    /**
     * Get the user that owns the Imunisasi
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function jenis()
    {
        return $this->belongsTo(JenisImun::class, 'id_jenis_imun', 'id');
    }
}
