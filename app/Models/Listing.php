<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Listing extends Model
{
    use HasFactory;

// If you don't want to use Model::unguard() in AppServiceProvider
    protected $fillable = [
        'title',
        'description',
        'tags',
        'company',
        'email',
        'location',
        'website',
        'logo'
    ];
    // public static function getAllListings()
    // {
    //     return [['id' => 1, 'title' => 'Listing One', 'description' => 'This is the first listing',], ['id' => 2, 'title' => 'Listing Two', 'description' => 'This is the second listing',]];
    // }
    // public static function find($id)
    // {
    //     $listings = self::getAllListings();
    //     foreach ($listings as $listing) {
    //         if ($listing['id'] == $id) {
    //             return $listing;
    //         }
    //     }
    //     return null;
    // }

    public function scopeFilter($query, array $filters)
    {
        if ($filters['tag'] ?? false) {
            $query->where('tags', 'like', '%' . request('tag') . '%');
        }

        if ($filters['search'] ?? false) {
            $query->where('title', 'like', '%' . request('search') . '%')
                ->orWhere('description', 'like', '%' . request('search') . '%')
                ->orWhere('tags', 'like', '%' . request('search') . '%');
        }
    }
}
