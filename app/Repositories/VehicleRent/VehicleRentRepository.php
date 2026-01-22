<?php

namespace App\Repositories\VehicleRent;

use App\Repositories\VehicleRent\VehicleRentRepositoryInterface;
use App\Models\Transaction\VehicleRent;
use App\Models\View\VW_VehicleRent;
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

class VehicleRentRepository implements VehicleRentRepositoryInterface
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

    public function getVehicleRent(Request $request)
    {
        try {
            $query = VW_VehicleRent::withPerformer();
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

    public function findVehicleRentById($id, $isDetail)
    {
        try {
            $data = null;
            if ($isDetail) {
                $data = VW_VehicleRent::with(['attachment' => function ($q) {
                    $q->where('deleted_at', null);
                }, 'vehicle.attachment' => function ($q) {
                    $q->where('deleted_at', null);
                }])->active()->where('id', $id)->first();
            } else {
                $data = VehicleRent::with(['attachment' => function ($q) {
                    $q->where('deleted_at', null);
                }])->active()->where('id', $id)->first();
            }

            return ApiResponse::sendResponse($data, "Data found");
        } catch (Exception $e) {
            return ApiResponse::rollback($e);
        }
    }

    public function createVehicleRent(Request $request)
    {
        DB::beginTransaction();
        try {

            $VehicleRent = VehicleRent::create([
                'spk_number' => $request->spk_number,
                'vehicle_id' => $request->vehicle_id,
                'location_id' => $request->location_id,
                'user_work_unit_id' => $request->user_work_unit_id,
                'start_rent' => $request->start_rent,
                'end_rent' => $request->end_rent,
                'rent_price' => $request->rent_price,
                'note' => $request->note,
                'rent_status' => $request->rent_status,
                'previous_contract_id' => $request->previous_contract_id,
            ]);

            if ($request->has('attachment')) {
                foreach ($request->attachment as $index => $attachment) {

                    if ($attachment) {
                        $file = $request->file("attachment.$index.file");
                        $isExternal = $attachment['is_external'] ?? 0;
                        // Generate nama file dengan prefix sesuai tipe data
                        $prefix = "VRN_";
                        $fileName = !$isExternal ? $prefix . uniqid() . '.' . $file->getClientOriginalExtension() : null;

                        // Simpan file ke folder storage/attachments
                        $filePath = !$isExternal ? $file->storeAs('attachment', $fileName, 'public') : null;

                        if (!$attachment['deleted_at']) {
                            Attachment::create([
                                'attachable_id' => $VehicleRent->id,
                                'attachable_type' => VehicleRent::class,
                                'file_name' => $fileName,
                                'file_path' => $filePath,
                                'mime_type' => !$isExternal ? $file->getClientMimeType() : null,
                                'file_size' => !$isExternal ? $file->getSize() : null,
                                'is_external' => $isExternal,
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

    public function updateVehicleRent(Request $request)
    {
        DB::beginTransaction();
        try {

            $VehicleRent = VehicleRent::find($request->id);

            if (!$VehicleRent) {
                return ApiResponse::sendResponse(null, "Data not found", 404);
            }

            $VehicleRent->update([
                'spk_number' => $request->spk_number,
                'vehicle_id' => $request->vehicle_id,
                'location_id' => $request->location_id,
                'user_work_unit_id' => $request->user_work_unit_id,
                'start_rent' => $request->start_rent,
                'end_rent' => $request->end_rent,
                'rent_price' => $request->rent_price,
                'note' => $request->note,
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
                            $prefix = "VRN_";
                            $fileName = !$isExternal ? $prefix . uniqid() . '.' . $file->getClientOriginalExtension() : null;

                            // Simpan file ke folder storage/attachments
                            $filePath = !$isExternal ? $file->storeAs('attachment', $fileName, 'public') : null;

                            if (!$attachment['deleted_at']) {
                                Attachment::create([
                                    'attachable_id' => $VehicleRent->id,
                                    'attachable_type' => VehicleRent::class,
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

    public function deleteVehicleRent(Request $request)
    {
        DB::beginTransaction();
        try {

            $id = is_array($request->id) ? $request->id : (is_array($decoded = json_decode($request->id)) ? $decoded : [$request->id]);

            VehicleRent::whereIn('id', $id)->get()->map(fn($row) => $row->delete());

            DB::commit();
            return ApiResponse::sendResponse(null, "Success delete data");
        } catch (Exception $e) {
            return ApiResponse::rollback($e);
        }
    }
}
