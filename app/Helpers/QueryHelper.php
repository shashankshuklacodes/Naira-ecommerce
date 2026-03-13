<?php

namespace App\Helpers;

use Illuminate\Support\Str;

class QueryHelper
{
    // Generic function for filtering and pagination
    public static function filterAndPaginate($query, $request)
    {
        if ($request->has('true')) {
            $perPage = $request->input('pageLimit', 10);

            $searchFilter = $request->input('searchFilter');

            if ($searchFilter !== "") {
                $query->search($searchFilter);
            }

            return $query->paginate($perPage);
        }

        return null;
    }

    // Generic function for status-based filtering
    public static function getQueryByStatus($model, $status)
    {

        $dataQuery = $model::latest();
        switch ($status) {
            case 'active':
                $dataQuery->where('status', 1);
                break;
            case 'inactive':
                $dataQuery->where('status', 0);
                break;
            default:
                break;
        }

        return $dataQuery;
    }


    public static function changeStatus($model, $id)
    {
        $findModal = $model::find($id);
        if ($findModal) {
            $findModal->status = !$findModal->status;
            $findModal->save();
            return true;
        }

        return false;
    }

    public static function requestSingleFile($file, $folder)
    {
        $destinationPath = public_path($folder); // Path to the public directory
        $fileName = "public/$folder/" . time() . '_' . $file->getClientOriginalName();
        $file->move($destinationPath, $fileName);

        return $fileName;
    }

    public static function requestMultipleFile($fileArray, $folder, $disk = 'public')
    {
        $filePathArray = [];

        foreach ($fileArray as $file) {
            $encFileName = Str::random(40) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs($folder, $encFileName, $disk);
            $filePathArray[] = $path;
        }

        return $filePathArray;
    }
}
