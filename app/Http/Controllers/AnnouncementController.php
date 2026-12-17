<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;

// Models
use App\Models\Announcement;

class AnnouncementController extends Controller
{
    public function index() {

        return view('announcement');
    }

    public function getAllAnnouncement() {
        $allData = Announcement::getAll();

        return response()->json([
            'status' => 'success',
            'message' => 'Announcement fetched successfully!',
            'data' => $allData
        ], Response::HTTP_OK);
    }
    public function createAnnouncement(Request $request) {
        $validator = Validator::make($request->all(), [
            'id' => 'required|string|unique:announcement,id',
            'title' => 'required|string|max:75',
            'description' => 'required|string|max:150'
        ]);

        if ($validator->fails()) {
            return response()->json([
            'status' => 'error',
            'message' => 'Validation failure!',
            'data' => $validator->errors()
        ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $res = Announcement::createAnnouncement($validator->validated());

        return response()->json([
            'status' => 'success',
            'message' => 'Announcement created successfully!',
            'data' => $res
        ], Response::HTTP_CREATED);
    }
    public function updateAnnouncement(Request $request, $id) {
        $validator = Validator::make($request->all(), [
            'id' => 'sometimes|required|string|unique:announcement,id',
            'title' => 'sometimes|required|string|max:75',
            'description' => 'sometimes|required|string|max:150'
        ]);

        if ($validator->fails()) {
            return response()->json([
            'status' => 'error',
            'message' => 'Validation failure!',
            'data' => $validator->errors()
        ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $res = Announcement::updateById($id, $validator->validated());

        if (!$res) {
            return response()->json([
            'status' => 'success',
            'message' => 'Announcement not found'
        ], Response::HTTP_NOT_FOUND);
        } 

        return response()->json([
            'status' => 'success',
            'message' => 'Announcement updated successfully!',
            'data' => $res
        ], Response::HTTP_OK);
    }
    public function deleteAnnouncement($id){
        $res = Announcement::deleteById($id);

        if (!$res) {
            return response()->json([
            'status' => 'success',
            'message' => 'Announcement not found'
        ], Response::HTTP_NOT_FOUND);
        } 
        return response()->json([
            'status' => 'success',
            'message' => 'Announcement deleted successfully!',
            'data' => $res
        ], Response::HTTP_OK);
    }
}
