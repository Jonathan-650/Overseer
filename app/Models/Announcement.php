<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Announcement extends Model
{
    use HasFactory;

    protected $table = 'announcement';
    protected $primaryKey = 'id';
    public $incrementing = false;
    public $timestamps = true;

    protected $fillable = [
        'id', 'title', 'description', 'created_by', 'created_at', 'updated_at'
    ];

    public static function getRandom() {
        return self::inRandomOrder()->value('id');
    }

    public static function getAll() {
        return self::all();
    }

    public static function createAnnouncement(array $data) {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['created_by'] = '1';
        $data['updated_at'] = date('Y-m-d H:i:s');
        return self::create($data);
    }

    public static function updateById($id, array $data) {
        $announcement = self::find($id);

        if(!$announcement){
            return null;
        }

        $announcement->update($data);

        return $announcement->fresh();
    }

    public static function deleteById($id) {
        $announcement = self::find($id);

        if (!$announcement) {
            return false;
        }

        return $announcement->delete();
    }
}
