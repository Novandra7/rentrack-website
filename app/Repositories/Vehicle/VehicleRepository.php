<?php

namespace App\Repositories\Vehicle;

use App\Repositories\Vehicle\VehicleRepositoryInterface;
use App\Models\Master\Vehicle;
use App\Models\View\VW_Vehicle;
use App\Models\Mid\Attachment;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Helpers\ApiResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

use Exception;

use DB;
use Genie;

class VehicleRepository implements VehicleRepositoryInterface
{
    private static function generateButtonAct($status, $id)
    {
        $actionButton = [];
        if (Auth::user()->can('add articles')) {
            $actionButton[] = ['name' => 'Edit', 'action' => 'edit', 'icon' => 'edit', 'id' => $id];
            $actionButton[] = ['name' => 'Delete', 'action' => 'delete', 'icon' => 'close', 'id' => $id];
            $actionButton[] = ['name' => 'Detail', 'action' => 'detail', 'icon' => 'eye', 'id' => $id];
        }

        return $actionButton;
    }

    public function getVehicle(Request $request)
    {
        try {
            $query = VW_Vehicle::withPerformer();
            $query = isset($request->onlyActive) ? ($request->onlyActive ? $query->active() : $query) : $query->active();

            $dxData = Genie::dxData($query, $request, [], [], ['created_at' => 'desc']);

            $no = $request->skip ?? 0;
            // dd(collect($dxData['data']));
            $tempData = collect($dxData['data'])->map(function ($row, $index) {
                if (isset($request->generateButtonAct)) {
                    if ($request->generateButtonAct) {
                        $row->aksi = self::generateButtonAct("", $row->id);
                    }
                } else {
                    $row->aksi = self::generateButtonAct("", $row->id);
                }

                return $row;
            });

            $result = ['data' => $tempData, 'summary' => $dxData['summary'], 'totalCount' => $dxData['totalCount']];
            return ApiResponse::sendResponse($result, "Success fetch data");
        } catch (Exception $e) {
            return ApiResponse::rollback($e);
        }
    }

    public function findVehicleById($id, $isDetail)
    {
        try {
            $data = null;
            if ($isDetail) {
                $data = VW_Vehicle::with(['attachment' => function ($q) {
                    $q->where('deleted_at', null);
                }])->active()->where('id', $id)->first();
            } else {
                $data = Vehicle::with(['attachment' => function ($q) {
                    $q->where('deleted_at', null);
                }])->active()->where('id', $id)->first();
            }

            return ApiResponse::sendResponse($data, "Data found");
        } catch (Exception $e) {
            return ApiResponse::rollback($e);
        }
    }

    public function createVehicle(Request $request)
    {
        DB::beginTransaction();
        try {

            $Vehicle = Vehicle::create([
                'fuel_type_id' => $request->fuel_type_id,
                'vehicle_type_id' => $request->vehicle_type_id,
                'vehicle_model_id' => $request->vehicle_model_id,
                'vendor_id' => $request->vendor_id,
                'manufacture_year' => $request->manufacture_year,
                'license_plate' => $request->license_plate,
                'vehicle_company_number' => $request->vehicle_company_number,
            ]);

            if ($request->has('attachment')) {
                foreach ($request->attachment as $index => $attachment) {

                    if ($attachment) {
                        $file = $request->file("attachment.$index.file");

                        $isExternal = $attachment['is_external'] ?? 0;
                        // Generate nama file dengan prefix sesuai tipe data
                        $prefix = "VHC_";
                        $fileName = !$isExternal ? $prefix . uniqid() . '.' . $file->getClientOriginalExtension() : null;

                        // Simpan file ke folder storage/attachments
                        $filePath = !$isExternal ? $file->storeAs('attachment', $fileName, 'public') : null;

                        if (!$attachment['deleted_at']) {
                            Attachment::create([
                                'attachable_id' => $Vehicle->id,
                                'attachable_type' => Vehicle::class,
                                'file_name' => $fileName,
                                'file_path' => $filePath,
                                'mime_type' => !$isExternal ? $file->getClientMimeType() : null,
                                'file_size' => !$isExternal ? $file->getSize() : null,
                                'is_external' => $attachment['is_external'] ?? 0,
                                'url_external' => $attachment['url_external'] ?? null,
                                'description' => $attachment['description'] ?? null,
                            ]);
                        }
                    }
                }
            }

            DB::commit();
            return ApiResponse::sendResponse(null, "Success create data");
        } catch (Exception $e) {
            return ApiResponse::rollback($e);
        }
    }

    public function updateVehicle(Request $request)
    {
        DB::beginTransaction();
        try {

            $Vehicle = Vehicle::find($request->id);

            if (!$Vehicle) {
                return ApiResponse::sendResponse(null, "Data not found", 404);
            }

            $Vehicle->update([
                'fuel_type_id' => $request->fuel_type_id,
                'vehicle_type_id' => $request->vehicle_type_id,
                'vehicle_model_id' => $request->vehicle_model_id,
                'vendor_id' => $request->vendor_id,
                'manufacture_year' => $request->manufacture_year,
                'license_plate' => $request->license_plate,
                'vehicle_company_number' => $request->vehicle_company_number,
            ]);


            if ($request->has('attachment')) {
                foreach ($request->attachment as $index => $attachment) {

                    if ($attachment) {
                        $file = $request->file("attachment.$index.file");
                        $fileId = $attachment['id'] ?? null;
                        $isExternal = intval($attachment['is_external']) ?? 0;

                        // dd(intval($attachment['is_external']));
                        if (!$fileId) {
                            // Generate nama file dengan prefix sesuai tipe data
                            $prefix = "VHC_";
                            $fileName = !$isExternal ? $prefix . uniqid() . '.' . $file->getClientOriginalExtension() : null;

                            // Simpan file ke folder storage/attachments
                            $filePath = !$isExternal ? $file->storeAs('attachment', $fileName, 'public') : null;

                            if (!$attachment['deleted_at']) {
                                Attachment::create([
                                    'attachable_id' => $Vehicle->id,
                                    'attachable_type' => Vehicle::class,
                                    'file_name' => $fileName,
                                    'file_path' => $filePath,
                                    'mime_type' => !$isExternal ? $file->getClientMimeType() : null,
                                    'file_size' => !$isExternal ? $file->getSize() : null,
                                    'is_external' => $isExternal,
                                    'url_external' => $attachment['url_external'] ?? null,
                                    'description' => $attachment['description'] ?? null,
                                ]);
                            }
                        } else {
                            $file = Attachment::find($fileId);
                            if ($attachment['deleted_at']) {
                                $file->delete();
                            } else {
                                $file->update([
                                    'is_external' => $isExternal,
                                    'url_external' => $attachment['url_external'] ?? null,
                                    'description' => $attachment['description'] ?? null,
                                ]);
                            }
                        }
                    }
                }
            }

            DB::commit();
            return ApiResponse::sendResponse(null, "Success update data");
        } catch (Exception $e) {
            return ApiResponse::rollback($e);
        }
    }

    public function deleteVehicle(Request $request)
    {
        DB::beginTransaction();
        try {

            $id = is_array($request->id) ? $request->id : (is_array($decoded = json_decode($request->id)) ? $decoded : [$request->id]);

            Vehicle::whereIn('id', $id)->get()->map(fn($row) => $row->delete());

            DB::commit();
            return ApiResponse::sendResponse(null, "Success delete data");
        } catch (Exception $e) {
            return ApiResponse::rollback($e);
        }
    }
}
