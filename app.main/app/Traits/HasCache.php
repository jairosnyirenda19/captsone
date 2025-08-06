<?php

namespace App\Traits;

use Illuminate\Support\Facades\Cache;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

trait HasCache
{
    use HasAdvanceRouteBinding;

    public static function bootHasCache(bool $shouldCache = true)
    {
        if(!$shouldCache)
            return;

        static::retrieved(function($model){
            $cacheKey = (new static)->cacheKey($model->getKey());
            Cache::add($cacheKey, $model, 86400);
        });

        static::created(function($model){
            $cacheKey = (new static)->cacheKey($model->getKey());
            Cache::add($cacheKey, $model, 86400);
        });

        static::updated(function($model){
            $cacheKey = (new static)->cacheKey($model->getKey());
            Cache::forget($cacheKey);
            Cache::add($cacheKey, $model, 86400);
        });

        static::deleted(function($model){
            $cacheKey = (new static)->cacheKey($model->getKey());
            Cache::forget($cacheKey);
        });
    }

    public static function scopeCached($query, $id)
    {
        $cacheKey = (new static)->cacheKey($id);   
        return Cache::remember($cacheKey, 86400, function () use($query, $id) {
            return $query->where('id', $id)->get();
        });
    }

    public static function find($id, $columns = ['*'])
    {
        $builder = (new self)->newQuery();
        if(is_array($id))
        {
            # $models = self::findMany($id, $columns);
            $models = [];
            foreach ($id as $keyId) 
            {
                $cacheKey = (new static)->cacheKey($keyId);
                $models[] = Cache::remember($cacheKey, 86400, function () use($builder, $columns, $keyId) {
                    $builder->getQuery()->where($builder->getModel()->getQualifiedKeyName(), '=', $keyId);   
                    return $builder->first($columns);
                });

                if(Cache::get($cacheKey) == null) Cache::forget($cacheKey);
            }

            $models = array_diff($models, [null]);
            return Collection::make($models);
        }

        $cacheKey = (new static)->cacheKey($id);
        $model = Cache::remember($cacheKey, 86400, function () use($builder, $columns, $id) {
            $builder->getQuery()->where($builder->getModel()->getQualifiedKeyName(), '=', $id);  
            return $builder->first($columns);
        });
        if(Cache::get($cacheKey) == null) Cache::forget($cacheKey);
        return $model;
    }

    protected function cacheKey(string $key)
    {
        return sprintf(
            "%s/%s",
            $this->getTable(),
            $key,
        );
    }
}
