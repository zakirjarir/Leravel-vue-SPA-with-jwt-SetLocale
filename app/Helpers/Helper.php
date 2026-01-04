<?php

namespace App\Helpers;


use Log;
use PHPUnit\Exception;

trait Helper
{
    public $permission = [];
    public $model;
    public $modelClass = '';
    public $childModel = '';
    public $perPage = 20;
    public $permissionMessage = 'Sorry, You do not have permission to perform this action..!!';
    public $exceptionMessage = 'Whoops, looks like something went wrong.';
    public $permissionMessageType = 'error';
    public $statusCode = array('-100', '-110', '-111', '-112', '-113', '-114', '-115', '-116', '-120');

    public function __construct()
    {
        $perPage = input('perPage');
        if ($perPage && $perPage > 0) {
            $this->perPage = $perPage;
        }
    }

    public function status()
    {
        try {
            $column = request()->input('column') ? request()->input('column') : 'status';
            $data = $this->model->where($this->model->getKeyName(), input('id'))->first();

            if (!$data) {
                return returnData(2000, null, 'Data Not found');
            }

            if (request()->input('change_status')) {
                $data->{$column} = request()->input('change_status');
                $data->save();

                return returnData(2000, 'success', "Status Changed");
            }

            if ($data->{$column} == 1) {
                $data->{$column} = 0;
                $data->save();

                return returnData(2000, 'warning', "Successfully $column Changed");
            } else {
                $data->{$column} = 1;
                $data->save();

                return returnData(2000, 'success', "Successfully $column Changed");
            }
        } catch (\Exception $exception) {
            return returnData(5000, $exception->getMessage(), 'Not Updated');
        }
    }

    public function notPermitted()
    {
        $data = [];
        $data['status'] = 5001;
        $data['message'] = $this->permissionMessage;
        $data['type'] = $this->permissionMessageType;
        return response()->json($data);
    }

    public function insertFile($fileName, $module_type = 2)
    {
        $orgName = request()->file($fileName)->getClientOriginalName();
        $extension = request()->file($fileName)->getClientOriginalExtension();
        $size = request()->file($fileName)->getSize();
        $timestamp = now()->format('Ymd_His');
        $newFileName = $timestamp . '_' . str_replace(' ', '_', $orgName);
        $path = request()->file('file')->storeAs('uploads', str_replace(' ', '_', $newFileName), 'public');

        $sizeInMb = round(($size / 1000) / 1000, 2);

        return [
            'path' => $path,
            'name' => $newFileName,
            'extension' => $extension,
            'size' => $sizeInMb,
        ];
    }
}
