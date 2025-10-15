<?php
// app/Models/Blog.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    protected $table = 'blog';
    protected $primaryKey = 'iBlogId';
    public $timestamps = true; // uses created_at, updated_at

    protected $fillable = [
        'strBlogTitle',
        'strSlug',
        'strBlogImage',
        'strBlogDescription',
        'blog_date',
        'metaTitle',
        'metaDescription',
        'iStatus',
        'isDelete',
        'strIP',
        'created_at',
        'updated_at',
    ];

    // Scope: only active & not deleted
    public function scopeActive($q)
    {
        return $q->where('iStatus', 1)->where('isDelete', 0);
    }

    public function scopeNotDeleted($q)
    {
        return $q->where('isDelete', 0);
    }
}
