<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Exception;


class NewMessageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $heading = 'New Message';
        return view('pages.new-message', compact('heading'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }


    public function sendMessage(Request $request)
    {
        try {

            $validation = Validator::make(
                $request->all(),
                [
                    'number' => [
                        'required',
                        'numeric',
                        'digits:12',
                        'regex:/^91\d{10}$/', // must start with 91 and be 12 digits long
                    ],
                    'messageType' => 'required|in:file-u,text-u',
                    'message' => 'nullable|required_if:messageType,text-u|string',
                    'file' => 'nullable|required_if:messageType,file-u|mimes:jpg,png,gif,pdf,xlsx,csv',
                ],
                [
                    'number.required' => 'Please enter a phone number.',
                    'number.numeric' => 'The phone number must contain only digits.',
                    'number.digits' => 'The phone number must be exactly 12 digits long.',
                    'number.regex' => 'The phone number must start with 91 followed by 10 digits.',
                    'messageType.required' => 'Please select the message type.',
                    'messageType.in' => 'Invalid message type selected.',
                    'message.required_if' => 'The message field is required when message type is text.',
                    'file.required_if' => 'A file is required when message type is file.',
                    'file.mimes' => 'Only JPG, PNG, GIF, PDF, XLSX, and CSV files are allowed.',
                ]
            );


            if ($validation->fails()) {
                throw new Exception($validation->errors()->first(), 422);
            }


        } catch (Exception $e) {
            //throw $th;
        }
    }
}
