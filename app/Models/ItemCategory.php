<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Override;

class ItemCategory extends Model
{
    use HasFactory;
    use SoftDeletes;

    public function masterItems()
    {
        return $this->belongsToMany(MasterItem::class, 'master_item_categories', 'item_categories_id', 'master_items_id')->using(MasterItemCategory::class);
    }
}
