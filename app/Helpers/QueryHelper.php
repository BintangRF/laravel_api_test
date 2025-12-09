<?php

namespace App\Helpers;

use Illuminate\Database\Eloquent\Builder;

class QueryHelper
{
    public static function apply(Builder $query, array $params, array $searchable = [], array $filterable = [], array $sortable = [])
    {
        if (!empty($params['search']) && !empty($searchable)) {
            $query->where(function($q) use ($params, $searchable) {
                foreach ($searchable as $field) {
                    $q->orWhere($field, 'like', '%' . $params['search'] . '%');
                }
            });
        }

        if (!empty($params['filter']) && !empty($filterable)) {
            foreach ($params['filter'] as $field => $value) {
                if (in_array($field, $filterable)) {
                    $query->where($field, $value);
                }
            }
        }

        if (!empty($params['sort']) && !empty($sortable)) {
            $sorts = explode(',', $params['sort']);
            $field = $sorts[0];
            $direction = isset($sorts[1]) && strtolower($sorts[1]) === 'desc' ? 'desc' : 'asc';

            if (in_array($field, $sortable)) {
                $query->orderBy($field, $direction);
            }
        }

        return $query;
    }
}
