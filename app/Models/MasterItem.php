<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterItem extends Model
{
    use HasFactory;
    use SoftDeletes;

    public function ItemCategory()
    {
        return $this->belongsToMany(ItemCategory::class, 'master_item_categories', 'master_items_id', 'item_categories_id')->using(MasterItemCategory::class);
    }
}
